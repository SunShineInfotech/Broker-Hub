<?php
// v1_api/finance.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('finance', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('finance', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('finance', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type           = isset($postData['type'])           ? intval($postData['type'])           : 0;
$company_id     = isset($postData['company_id'])     ? intval($postData['company_id'])     : 0;
$employee_id    = isset($postData['employee_id'])    ? intval($postData['employee_id'])    : 0;
$category_id    = isset($postData['category_id'])    ? intval($postData['category_id'])    : 0;
$account_id     = isset($postData['account_id'])     ? intval($postData['account_id'])     : 0;
$transaction_id = isset($postData['transaction_id']) ? intval($postData['transaction_id']) : 0;
$transfer_id    = isset($postData['transfer_id'])    ? intval($postData['transfer_id'])    : 0;
$category_type  = isset($postData['category_type'])  ? intval($postData['category_type'])  : 0;   // 1 = income, 2 = expense
$amount         = isset($postData['amount']) && is_numeric($postData['amount']) ? round(floatval($postData['amount']), 2) : 0;

if ($company_id <= 0)  { sendResponse('finance', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('finance', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('finance', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'finance');
if (!$permission['can_view']) {
    sendResponse('finance', ['status' => 'error', 'message' => 'You do not have permission to view finance records'], 403);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── CATEGORY LIST ─────────────────────────────────────────────────────────
    case 1:
        if ($category_type != 1 && $category_type != 2) { $code = 400; $response = ['status' => 'error', 'message' => 'Category type must be income or expense']; break; }

        $result = dbQ($sql, "SELECT id, company_id, txn_type, name, nature, description, status, is_deleted, created_at, updated_at
                             FROM tbl_transaction_category
                             WHERE company_id = $company_id AND txn_type = $category_type AND status = 1 AND is_deleted IN (0, 1)
                             ORDER BY name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = [
                'status'     => 'success',
                'data'       => $rows,
                'total'      => count($rows),
                'can_add'    => $permission['can_add'],
                'can_edit'   => $permission['can_edit'],
                'can_delete' => $permission['can_delete'],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load finance categories'];
        }
        break;

    // ── CATEGORY ADD / UPDATE ─────────────────────────────────────────────────
    case 2:
        $name        = isset($postData['name'])        ? trim($postData['name'])        : '';
        $nature      = isset($postData['nature'])      ? intval($postData['nature'])    : 0;
        $description = isset($postData['description']) ? mysqli_real_escape_string($sql, trim($postData['description'])) : '';

        if ($category_id > 0 && !$permission['can_edit'])  { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit categories']; break; }
        if ($category_id <= 0 && !$permission['can_add'])  { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add categories'];  break; }
        if ($category_type != 1 && $category_type != 2)    { $code = 400; $response = ['status' => 'error', 'message' => 'Category type must be income or expense'];      break; }
        if ($name === '')                                  { $code = 400; $response = ['status' => 'error', 'message' => 'Category name is required'];                    break; }
        if (mb_strlen($name) > 100)                        { $code = 400; $response = ['status' => 'error', 'message' => 'Category name can be maximum 100 characters'];  break; }

        $name = mysqli_real_escape_string($sql, $name);

        $duplicateResult = dbQ($sql, "SELECT id FROM tbl_transaction_category
                                      WHERE company_id = $company_id AND txn_type = $category_type AND LOWER(name) = LOWER('$name')
                                        AND is_deleted IN (0, 1) AND id <> $category_id
                                      LIMIT 1");
        if ($duplicateResult && mysqli_num_rows($duplicateResult) > 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'This category already exists'];
            break;
        }

        $nature_value = $nature != 0 ? $nature : 'NULL';

        if ($category_id > 0) {
            $query = "UPDATE tbl_transaction_category
                      SET name        = '$name',
                          nature      = $nature_value,
                          description = '$description',
                          updated_by  = $employee_id
                      WHERE id = $category_id AND company_id = $company_id AND txn_type = $category_type AND is_deleted IN (0, 1)";
        } else {
            $query = "INSERT INTO tbl_transaction_category
                        (company_id, txn_type, name, nature, description, status, created_by, is_deleted)
                      VALUES
                        ($company_id, $category_type, '$name', $nature_value, '$description', 1, $employee_id, 1)";
        }

        if (dbQ($sql, $query)) {
            if ($category_id <= 0) {
                $category_id = mysqli_insert_id($sql);
            }
            $response = ['status' => 'success', 'message' => 'Category saved', 'data' => ['id' => $category_id]];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save category'];
        }
        break;

    // ── CATEGORY DELETE (soft) ────────────────────────────────────────────────
    case 3:
        if ($category_id <= 0)          { $code = 400; $response = ['status' => 'error', 'message' => 'Category ID is required'];                           break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to archive categories']; break; }

        $usedResult = dbQ($sql, "SELECT id FROM tbl_transaction WHERE company_id = $company_id AND category_id = $category_id AND is_deleted IN (0, 1) LIMIT 1");
        if ($usedResult && mysqli_num_rows($usedResult) > 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'This category is already used by transactions and cannot be archived'];
            break;
        }

        $result = dbQ($sql, "UPDATE tbl_transaction_category SET is_deleted = 2, updated_by = $employee_id WHERE id = $category_id AND company_id = $company_id AND is_deleted IN (0, 1)");

        if ($result && mysqli_affected_rows($sql) > 0) {
            $response = ['status' => 'success', 'message' => 'Category archived'];
        } else {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Category not found or could not be archived'];
        }
        break;

    // ── ACCOUNT LIST ──────────────────────────────────────────────────────────
    case 4:
        $result = dbQ($sql, "SELECT id, account_name, account_type, account_number, ifsc, branch_name, holder_name, upi_id,
                                    opening_balance, current_balance, status, created_at
                             FROM tbl_finance_account
                             WHERE company_id = $company_id AND is_deleted IN (0, 1)
                             ORDER BY account_name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = [
                'status'     => 'success',
                'data'       => $rows,
                'total'      => count($rows),
                'can_add'    => $permission['can_add'],
                'can_edit'   => $permission['can_edit'],
                'can_delete' => $permission['can_delete'],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load accounts. Run finance_migration.sql first.'];
        }
        break;

    // ── ACCOUNT ADD / UPDATE ──────────────────────────────────────────────────
    case 5:
        $account_name    = isset($postData['account_name'])    ? trim($postData['account_name'])      : '';
        $account_type    = isset($postData['account_type'])    ? intval($postData['account_type'])    : 1;
        $account_number  = isset($postData['account_number'])  ? mysqli_real_escape_string($sql, trim($postData['account_number'])) : '';
        $ifsc            = isset($postData['ifsc'])            ? mysqli_real_escape_string($sql, trim($postData['ifsc']))           : '';
        $branch_name     = isset($postData['branch_name'])     ? mysqli_real_escape_string($sql, trim($postData['branch_name']))    : '';
        $holder_name     = isset($postData['holder_name'])     ? mysqli_real_escape_string($sql, trim($postData['holder_name']))    : '';
        $upi_id          = isset($postData['upi_id'])          ? mysqli_real_escape_string($sql, trim($postData['upi_id']))         : '';
        $opening_balance = isset($postData['opening_balance']) ? round(floatval($postData['opening_balance']), 2)                   : 0;

        if ($account_id > 0 && !$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit accounts'];  break; }
        if ($account_id <= 0 && !$permission['can_add']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add accounts'];   break; }
        if ($account_name === '')                        { $code = 400; $response = ['status' => 'error', 'message' => 'Account name is required'];                     break; }
        if (mb_strlen($account_name) > 120)              { $code = 400; $response = ['status' => 'error', 'message' => 'Account name can be maximum 120 characters'];   break; }
        if ($account_type < 1 || $account_type > 4)      { $code = 400; $response = ['status' => 'error', 'message' => 'Account type is not valid'];                    break; }
        if ($opening_balance < 0)                        { $code = 400; $response = ['status' => 'error', 'message' => 'Opening balance can not be negative'];          break; }

        logHide($account_number);
        $account_name = mysqli_real_escape_string($sql, $account_name);

        $duplicateResult = dbQ($sql, "SELECT id FROM tbl_finance_account
                                      WHERE company_id = $company_id AND LOWER(account_name) = LOWER('$account_name')
                                        AND is_deleted IN (0, 1) AND id <> $account_id
                                      LIMIT 1");
        if ($duplicateResult && mysqli_num_rows($duplicateResult) > 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'An account with this name already exists'];
            break;
        }

        if ($account_id > 0) {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_finance_account WHERE id = $account_id AND company_id = $company_id AND is_deleted IN (0, 1)");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Account not found'];
                break;
            }

            // Balance is not changed from here
            $query = "UPDATE tbl_finance_account
                      SET account_name   = '$account_name',
                          account_type   = $account_type,
                          account_number = '$account_number',
                          ifsc           = '$ifsc',
                          branch_name    = '$branch_name',
                          holder_name    = '$holder_name',
                          upi_id         = '$upi_id',
                          updated_by     = $employee_id
                      WHERE id = $account_id AND company_id = $company_id";
        } else {
            $query = "INSERT INTO tbl_finance_account
                        (company_id, account_name, account_type, account_number, ifsc,
                         branch_name, holder_name, upi_id, opening_balance, current_balance,
                         status, created_by, is_deleted)
                      VALUES
                        ($company_id, '$account_name', $account_type, '$account_number', '$ifsc',
                         '$branch_name', '$holder_name', '$upi_id', $opening_balance, $opening_balance,
                         1, $employee_id, 1)";
        }

        if (dbQ($sql, $query)) {
            if ($account_id <= 0) {
                $account_id = mysqli_insert_id($sql);
            }
            $response = ['status' => 'success', 'message' => 'Account saved', 'data' => ['id' => $account_id]];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save account'];
        }
        break;

    // ── ACCOUNT DELETE (soft) ─────────────────────────────────────────────────
    case 6:
        if ($account_id <= 0)           { $code = 400; $response = ['status' => 'error', 'message' => 'Account ID is required'];                         break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to archive accounts']; break; }

        $transactionResult = dbQ($sql, "SELECT id FROM tbl_transaction WHERE company_id = $company_id AND account_id = $account_id AND is_deleted IN (0, 1) LIMIT 1");
        $transferResult    = dbQ($sql, "SELECT id FROM tbl_finance_transfer WHERE company_id = $company_id AND is_deleted IN (0, 1) AND (from_account_id = $account_id OR to_account_id = $account_id) LIMIT 1");

        if (($transactionResult && mysqli_num_rows($transactionResult) > 0) || ($transferResult && mysqli_num_rows($transferResult) > 0)) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'This account has transaction history and cannot be archived'];
            break;
        }

        $result = dbQ($sql, "UPDATE tbl_finance_account SET is_deleted = 2, updated_by = $employee_id WHERE id = $account_id AND company_id = $company_id AND is_deleted IN (0, 1)");

        if ($result && mysqli_affected_rows($sql) > 0) {
            $response = ['status' => 'success', 'message' => 'Account archived'];
        } else {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Account not found'];
        }
        break;

    // ── TRANSACTION LIST ──────────────────────────────────────────────────────
    case 7:
        $kind      = isset($postData['kind'])      ? trim($postData['kind'])      : 'all';
        $from_date = isset($postData['from_date']) ? trim($postData['from_date']) : '';
        $to_date   = isset($postData['to_date'])   ? trim($postData['to_date'])   : '';

        if (!in_array($kind, ['all', 'income', 'expense'])) { $code = 400; $response = ['status' => 'error', 'message' => 'Invalid transaction kind']; break; }

        $where = "t.company_id = $company_id AND t.is_deleted IN (0, 1)";
        if ($kind === 'income')      { $where .= " AND t.txn_type = 1"; }
        if ($kind === 'expense')     { $where .= " AND t.txn_type = 2"; }
        if (isValidDate($from_date)) { $where .= " AND t.txn_date >= '$from_date'"; }
        if (isValidDate($to_date))   { $where .= " AND t.txn_date <= '$to_date'"; }
        if ($account_id > 0)         { $where .= " AND t.account_id = $account_id"; }
        if ($category_id > 0)        { $where .= " AND t.category_id = $category_id"; }

        $result = dbQ($sql, "SELECT t.*, c.name AS category_name, a.account_name, e.full_name AS created_by_name
                             FROM tbl_transaction t
                             LEFT JOIN tbl_transaction_category c ON c.id = t.category_id AND c.company_id = t.company_id
                             LEFT JOIN tbl_finance_account a ON a.id = t.account_id AND a.company_id = t.company_id
                             LEFT JOIN tbl_employee e ON e.id = t.created_by
                             WHERE $where
                             ORDER BY t.txn_date DESC, t.id DESC");

        if ($result) {
            $rows          = [];
            $income_total  = 0;
            $expense_total = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['txn_type'] == 1) {
                    $income_total += (float)$row['amount'];
                } else {
                    $expense_total += (float)$row['amount'];
                }
                $rows[] = $row;
            }
            $response = [
                'status'        => 'success',
                'data'          => $rows,
                'total'         => count($rows),
                'income_total'  => round($income_total, 2),
                'expense_total' => round($expense_total, 2),
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load finance transactions'];
        }
        break;

    // ── TRANSACTION ADD / UPDATE ──────────────────────────────────────────────
    case 8:
        $kind             = isset($postData['kind'])             ? trim($postData['kind'])             : 'expense';
        $transaction_date = isset($postData['transaction_date']) ? trim($postData['transaction_date']) : $date;
        $payment_mode     = isset($postData['payment_mode'])     ? intval($postData['payment_mode'])   : 1;
        $reference_no     = isset($postData['reference_no'])     ? mysqli_real_escape_string($sql, trim($postData['reference_no'])) : '';
        $paid_to          = isset($postData['paid_to'])          ? mysqli_real_escape_string($sql, trim($postData['paid_to']))      : '';
        $notes            = isset($postData['notes'])            ? mysqli_real_escape_string($sql, trim($postData['notes']))        : '';
        $customer_id      = isset($postData['customer_id'])      ? intval($postData['customer_id'])    : 0;
        $lead_id          = isset($postData['lead_id'])          ? intval($postData['lead_id'])        : 0;
        $property_id      = isset($postData['property_id'])      ? intval($postData['property_id'])    : 0;
        $unit_id          = isset($postData['unit_id'])          ? intval($postData['unit_id'])        : 0;
        $txn_type         = $kind === 'income' ? 1 : 2;
        $is_update        = $transaction_id > 0;

        if ($is_update && !$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit transactions']; break; }
        if (!$is_update && !$permission['can_add']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add transactions'];  break; }
        if ($account_id <= 0)                       { $code = 400; $response = ['status' => 'error', 'message' => 'Account is required'];                             break; }
        if ($category_id <= 0)                      { $code = 400; $response = ['status' => 'error', 'message' => 'Category is required'];                            break; }
        if ($amount <= 0)                           { $code = 400; $response = ['status' => 'error', 'message' => 'Amount must be greater than 0'];                   break; }
        if (!isValidDate($transaction_date))        { $code = 400; $response = ['status' => 'error', 'message' => 'Transaction date is not valid'];                   break; }
        if ($payment_mode < 1 || $payment_mode > 6) { $code = 400; $response = ['status' => 'error', 'message' => 'Payment mode is not valid'];                       break; }

        $categoryResult = dbQ($sql, "SELECT id FROM tbl_transaction_category WHERE id = $category_id AND company_id = $company_id AND txn_type = $txn_type AND status = 1 AND is_deleted IN (0, 1)");
        if (!$categoryResult || mysqli_num_rows($categoryResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected category is not active for this transaction type'];
            break;
        }

        mysqli_begin_transaction($sql);

        // Old transaction
        $oldData     = null;
        $account_ids = [$account_id];
        if ($is_update) {
            $oldResult = dbQ($sql, "SELECT id, txn_type, account_id, amount FROM tbl_transaction WHERE id = $transaction_id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1 FOR UPDATE");
            $oldData   = $oldResult ? mysqli_fetch_assoc($oldResult) : null;
            if (!$oldData || $oldData['txn_type'] != $txn_type) {
                mysqli_rollback($sql);
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Transaction not found for edit'];
                break;
            }

            $old_account_id = (int)$oldData['account_id'];
            if ($old_account_id > 0 && $old_account_id != $account_id) {
                $account_ids[] = $old_account_id;
            }
        }

        // Lock accounts and get current balance
        sort($account_ids);
        $balances = [];
        foreach ($account_ids as $lock_id) {
            $accountResult = dbQ($sql, "SELECT current_balance FROM tbl_finance_account WHERE id = $lock_id AND company_id = $company_id AND status = 1 AND is_deleted IN (0, 1) LIMIT 1 FOR UPDATE");
            $accountData   = $accountResult ? mysqli_fetch_assoc($accountResult) : null;
            if ($accountData) {
                $balances[$lock_id] = (float)$accountData['current_balance'];
            }
        }
        if (count($balances) != count($account_ids)) {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected account is not active'];
            break;
        }

        // Reverse old amount: old income is minus, old expense is plus
        if ($oldData && $old_account_id > 0) {
            if ($oldData['txn_type'] == 1) {
                $balances[$old_account_id] -= (float)$oldData['amount'];
            } else {
                $balances[$old_account_id] += (float)$oldData['amount'];
            }
        }

        // Apply new amount: income is plus, expense is minus
        if ($txn_type == 1) {
            $balances[$account_id] += $amount;
        } else {
            $balances[$account_id] -= $amount;
        }

        if ($balances[$account_id] < -0.0001) {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'This expense exceeds the selected account balance'];
            break;
        }

        $reference_value = $reference_no === '' ? 'NULL' : "'$reference_no'";
        $paid_to_value   = $paid_to === ''      ? 'NULL' : "'$paid_to'";
        $notes_value     = $notes === ''        ? 'NULL' : "'$notes'";
        $customer_value  = $customer_id > 0     ? $customer_id : 'NULL';
        $lead_value      = $lead_id > 0         ? $lead_id : 'NULL';
        $property_value  = $property_id > 0     ? $property_id : 'NULL';
        $unit_value      = $unit_id > 0         ? $unit_id : 'NULL';

        if ($is_update) {
            $query = "UPDATE tbl_transaction
                      SET account_id   = $account_id,
                          txn_date     = '$transaction_date',
                          category_id  = $category_id,
                          amount       = $amount,
                          payment_mode = $payment_mode,
                          reference_no = $reference_value,
                          customer_id  = $customer_value,
                          paid_to      = $paid_to_value,
                          paid_by      = $employee_id,
                          lead_id      = $lead_value,
                          property_id  = $property_value,
                          unit_id      = $unit_value,
                          notes        = $notes_value,
                          updated_by   = $employee_id
                      WHERE id = $transaction_id AND company_id = $company_id AND is_deleted IN (0, 1)";
        } else {
            $query = "INSERT INTO tbl_transaction
                        (company_id, account_id, txn_type, txn_date, category_id, amount,
                         payment_mode, reference_no, customer_id, paid_to, paid_by,
                         lead_id, property_id, unit_id, notes, status, created_by, is_deleted)
                      VALUES
                        ($company_id, $account_id, $txn_type, '$transaction_date', $category_id, $amount,
                         $payment_mode, $reference_value, $customer_value, $paid_to_value, $employee_id,
                         $lead_value, $property_value, $unit_value, $notes_value, 1, $employee_id, 1)";
        }

        $ok = dbQ($sql, $query);
        if ($ok && !$is_update) {
            $transaction_id = mysqli_insert_id($sql);
        }

        // Save new balance
        foreach ($balances as $balance_id => $balance) {
            if ($ok) {
                $balance = round($balance, 2);
                $ok = dbQ($sql, "UPDATE tbl_finance_account SET current_balance = $balance, updated_by = $employee_id WHERE id = $balance_id AND company_id = $company_id");
            }
        }

        if ($ok) {
            mysqli_commit($sql);
            $response = [
                'status'  => 'success',
                'message' => $is_update ? 'Transaction updated' : 'Transaction recorded',
                'data'    => ['id' => $transaction_id],
            ];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save transaction'];
        }
        break;

    // ── TRANSACTION DELETE (soft) and reverse balance ─────────────────────────
    case 9:
        if ($transaction_id <= 0)       { $code = 400; $response = ['status' => 'error', 'message' => 'Transaction ID is required'];                        break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to delete transactions']; break; }

        mysqli_begin_transaction($sql);

        $oldResult = dbQ($sql, "SELECT account_id, txn_type, amount FROM tbl_transaction WHERE id = $transaction_id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1 FOR UPDATE");
        $oldData   = $oldResult ? mysqli_fetch_assoc($oldResult) : null;
        if (!$oldData) {
            mysqli_rollback($sql);
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Transaction not found'];
            break;
        }

        // Income is minus from balance, expense is plus in balance
        $old_account_id = (int)$oldData['account_id'];
        $old_amount     = (float)$oldData['amount'];
        $sign           = $oldData['txn_type'] == 1 ? '-' : '+';

        $balanceUpdate     = dbQ($sql, "UPDATE tbl_finance_account SET current_balance = current_balance $sign $old_amount, updated_by = $employee_id WHERE id = $old_account_id AND company_id = $company_id AND is_deleted IN (0, 1)");
        $transactionDelete = dbQ($sql, "UPDATE tbl_transaction SET is_deleted = 2, updated_by = $employee_id WHERE id = $transaction_id AND company_id = $company_id AND is_deleted IN (0, 1)");

        if ($balanceUpdate && $transactionDelete) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'Transaction removed and account balance reversed'];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete transaction'];
        }
        break;

    // ── ACCOUNT STATEMENT ─────────────────────────────────────────────────────
    case 10:
        $from_date = isset($postData['from_date']) ? trim($postData['from_date']) : '';
        $to_date   = isset($postData['to_date'])   ? trim($postData['to_date'])   : '';

        if ($account_id <= 0)          { $code = 400; $response = ['status' => 'error', 'message' => 'Account is required'];            break; }
        if ($from_date === '')         { $code = 400; $response = ['status' => 'error', 'message' => 'From date is required'];          break; }
        if ($to_date === '')           { $code = 400; $response = ['status' => 'error', 'message' => 'To date is required'];            break; }
        if (!isValidDate($from_date))  { $code = 400; $response = ['status' => 'error', 'message' => 'From date is not valid'];         break; }
        if (!isValidDate($to_date))    { $code = 400; $response = ['status' => 'error', 'message' => 'To date is not valid'];           break; }
        if ($from_date > $to_date)     { $code = 400; $response = ['status' => 'error', 'message' => 'To date must be after from date']; break; }

        $accountResult = dbQ($sql, "SELECT account_name, current_balance FROM tbl_finance_account WHERE id = $account_id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
        $accountData   = $accountResult ? mysqli_fetch_assoc($accountResult) : null;
        if (!$accountData) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Account not found'];
            break;
        }

        // All transactions and transfers of this account after from date
        $movement_query = "SELECT txn_date AS movement_date,
                                  CASE WHEN txn_type = 1 THEN amount ELSE -amount END AS movement,
                                  CASE WHEN txn_type = 1 THEN 'Income' ELSE 'Expense' END AS movement_type,
                                  reference_no AS reference, notes, amount, category_id, NULL AS transfer_id
                           FROM tbl_transaction
                           WHERE company_id = $company_id AND account_id = $account_id AND is_deleted IN (0, 1) AND txn_date >= '$from_date'
                           UNION ALL
                           SELECT transfer_date,
                                  CASE WHEN from_account_id = $account_id THEN -amount ELSE amount END,
                                  CASE WHEN from_account_id = $account_id THEN 'Transfer out' ELSE 'Transfer in' END,
                                  transfer_number, remarks, amount, NULL, id
                           FROM tbl_finance_transfer
                           WHERE company_id = $company_id AND (from_account_id = $account_id OR to_account_id = $account_id)
                             AND is_deleted IN (0, 1) AND transfer_date >= '$from_date'";

        // Opening balance = current balance - all movement after from date
        $netResult = dbQ($sql, "SELECT COALESCE(SUM(movement), 0) AS net FROM ($movement_query) movements");
        if (!$netResult) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to calculate account opening balance'];
            break;
        }
        $netData         = mysqli_fetch_assoc($netResult);
        $opening_balance = round((float)$accountData['current_balance'] - (float)$netData['net'], 2);

        $result = dbQ($sql, "SELECT m.*, c.name AS category_name
                             FROM ($movement_query) m
                             LEFT JOIN tbl_transaction_category c ON c.id = m.category_id AND c.company_id = $company_id
                             WHERE m.movement_date <= '$to_date'
                             ORDER BY m.movement_date ASC, COALESCE(m.transfer_id, 0) ASC");

        if ($result) {
            $rows         = [];
            $balance      = $opening_balance;
            $debit_total  = 0;
            $credit_total = 0;

            while ($row = mysqli_fetch_assoc($result)) {
                $movement = (float)$row['movement'];
                $balance += $movement;

                $row['running_balance'] = round($balance, 2);
                $row['debit']           = $movement < 0 ? abs($movement) : 0;
                $row['credit']          = $movement > 0 ? $movement : 0;

                $debit_total  += $row['debit'];
                $credit_total += $row['credit'];
                $rows[] = $row;
            }

            $response = [
                'status'          => 'success',
                'data'            => $rows,
                'account_name'    => $accountData['account_name'],
                'opening_balance' => $opening_balance,
                'closing_balance' => round($balance, 2),
                'debit_total'     => round($debit_total, 2),
                'credit_total'    => round($credit_total, 2),
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load account statement'];
        }
        break;

    // ── TRANSFER ADD ──────────────────────────────────────────────────────────
    case 11:
        $from_account_id = isset($postData['from_account_id']) ? intval($postData['from_account_id']) : 0;
        $to_account_id   = isset($postData['to_account_id'])   ? intval($postData['to_account_id'])   : 0;
        $transfer_date   = isset($postData['transfer_date'])   ? trim($postData['transfer_date'])     : $date;
        $transfer_number = isset($postData['transfer_number']) ? trim($postData['transfer_number'])   : '';
        $remarks         = isset($postData['remarks'])         ? mysqli_real_escape_string($sql, trim($postData['remarks'])) : '';

        if (!$permission['can_add'])               { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to transfer funds'];     break; }
        if ($from_account_id <= 0)                 { $code = 400; $response = ['status' => 'error', 'message' => 'From account is required'];                         break; }
        if ($to_account_id <= 0)                   { $code = 400; $response = ['status' => 'error', 'message' => 'To account is required'];                           break; }
        if ($from_account_id == $to_account_id)    { $code = 400; $response = ['status' => 'error', 'message' => 'From account and to account must be different'];    break; }
        if ($amount <= 0)                          { $code = 400; $response = ['status' => 'error', 'message' => 'Amount must be greater than 0'];                    break; }
        if (!isValidDate($transfer_date))          { $code = 400; $response = ['status' => 'error', 'message' => 'Transfer date is not valid'];                       break; }
        if ($transfer_number === '')               { $code = 400; $response = ['status' => 'error', 'message' => 'Transfer number is required'];                      break; }
        if (mb_strlen($transfer_number) > 60)      { $code = 400; $response = ['status' => 'error', 'message' => 'Transfer number can be maximum 60 characters'];     break; }

        mysqli_begin_transaction($sql);

        // Lock both accounts and get current balance
        $account_ids = [$from_account_id, $to_account_id];
        sort($account_ids);
        $balances = [];
        foreach ($account_ids as $lock_id) {
            $accountResult = dbQ($sql, "SELECT current_balance FROM tbl_finance_account WHERE id = $lock_id AND company_id = $company_id AND status = 1 AND is_deleted IN (0, 1) LIMIT 1 FOR UPDATE");
            $accountData   = $accountResult ? mysqli_fetch_assoc($accountResult) : null;
            if ($accountData) {
                $balances[$lock_id] = (float)$accountData['current_balance'];
            }
        }

        if (count($balances) != 2) {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Both accounts must be active in this company'];
            break;
        }
        if ($balances[$from_account_id] < $amount) {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'The source account does not have enough balance'];
            break;
        }

        $transfer_number = mysqli_real_escape_string($sql, $transfer_number);
        $from_balance    = round($balances[$from_account_id] - $amount, 2);
        $to_balance      = round($balances[$to_account_id] + $amount, 2);
        $new_id          = 0;

        $ok = dbQ($sql, "INSERT INTO tbl_finance_transfer
                           (company_id, transfer_number, from_account_id, to_account_id, amount,
                            transfer_date, remarks, created_by, is_deleted)
                         VALUES
                           ($company_id, '$transfer_number', $from_account_id, $to_account_id, $amount,
                            '$transfer_date', '$remarks', $employee_id, 1)");
        if ($ok) {
            $new_id = mysqli_insert_id($sql);
            $ok = dbQ($sql, "UPDATE tbl_finance_account SET current_balance = $from_balance, updated_by = $employee_id WHERE id = $from_account_id AND company_id = $company_id");
        }
        if ($ok) {
            $ok = dbQ($sql, "UPDATE tbl_finance_account SET current_balance = $to_balance, updated_by = $employee_id WHERE id = $to_account_id AND company_id = $company_id");
        }

        if ($ok) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'Account transfer completed', 'data' => ['id' => $new_id]];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to complete account transfer'];
        }
        break;

    // ── FINANCE DASHBOARD ─────────────────────────────────────────────────────
    case 12:
        $from_date = isset($postData['from_date']) ? trim($postData['from_date']) : date('Y-m-01');
        $to_date   = isset($postData['to_date'])   ? trim($postData['to_date'])   : $date;

        if (!isValidDate($from_date)) { $code = 400; $response = ['status' => 'error', 'message' => 'From date is not valid'];          break; }
        if (!isValidDate($to_date))   { $code = 400; $response = ['status' => 'error', 'message' => 'To date is not valid'];            break; }
        if ($from_date > $to_date)    { $code = 400; $response = ['status' => 'error', 'message' => 'To date must be after from date']; break; }

        // Account total
        $result       = dbQ($sql, "SELECT COUNT(*) AS account_count, COALESCE(SUM(current_balance), 0) AS account_balance
                                   FROM tbl_finance_account
                                   WHERE company_id = $company_id AND status = 1 AND is_deleted IN (0, 1)");
        $accountTotal = $result ? mysqli_fetch_assoc($result) : ['account_count' => 0, 'account_balance' => 0];

        // Income and expense total
        $result = dbQ($sql, "SELECT COALESCE(SUM(CASE WHEN txn_type = 1 THEN amount ELSE 0 END), 0) AS income,
                                    COALESCE(SUM(CASE WHEN txn_type = 2 THEN amount ELSE 0 END), 0) AS expense,
                                    COUNT(*) AS transaction_count
                             FROM tbl_transaction
                             WHERE company_id = $company_id AND is_deleted IN (0, 1) AND txn_type IN (1, 2)
                               AND txn_date BETWEEN '$from_date' AND '$to_date'");
        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to calculate finance dashboard'];
            break;
        }
        $total = mysqli_fetch_assoc($result);

        // Month wise income and expense
        $monthly = [];
        $result  = dbQ($sql, "SELECT DATE_FORMAT(txn_date, '%Y-%m') AS month,
                                     SUM(CASE WHEN txn_type = 1 THEN amount ELSE 0 END) AS income,
                                     SUM(CASE WHEN txn_type = 2 THEN amount ELSE 0 END) AS expense
                              FROM tbl_transaction
                              WHERE company_id = $company_id AND is_deleted IN (0, 1) AND txn_type IN (1, 2)
                                AND txn_date BETWEEN '$from_date' AND '$to_date'
                              GROUP BY DATE_FORMAT(txn_date, '%Y-%m')
                              ORDER BY month");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $monthly[] = $row;
            }
        }

        // Category wise expense
        $expense_categories = [];
        $result = dbQ($sql, "SELECT c.name, SUM(t.amount) AS amount
                             FROM tbl_transaction t
                             LEFT JOIN tbl_transaction_category c ON c.id = t.category_id AND c.company_id = t.company_id
                             WHERE t.company_id = $company_id AND t.txn_type = 2 AND t.is_deleted IN (0, 1)
                               AND t.txn_date BETWEEN '$from_date' AND '$to_date'
                             GROUP BY c.id, c.name
                             ORDER BY amount DESC");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $expense_categories[] = $row;
            }
        }

        // Active accounts
        $accounts = [];
        $result   = dbQ($sql, "SELECT id, account_name, account_type, current_balance
                               FROM tbl_finance_account
                               WHERE company_id = $company_id AND status = 1 AND is_deleted IN (0, 1)
                               ORDER BY account_name");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $accounts[] = $row;
            }
        }

        $response = [
            'status' => 'success',
            'data'   => [
                'account_count'      => (int)$accountTotal['account_count'],
                'account_balance'    => (float)$accountTotal['account_balance'],
                'income'             => (float)$total['income'],
                'expense'            => (float)$total['expense'],
                'net'                => (float)$total['income'] - (float)$total['expense'],
                'transaction_count'  => (int)$total['transaction_count'],
                'monthly'            => $monthly,
                'expense_categories' => $expense_categories,
                'accounts'           => $accounts,
            ],
        ];
        break;

    // ── TRANSFER LIST ─────────────────────────────────────────────────────────
    case 13:
        $result = dbQ($sql, "SELECT t.id, t.transfer_number, t.from_account_id, t.to_account_id, t.amount, t.transfer_date, t.remarks, t.created_at,
                                    a.account_name AS from_account_name, b.account_name AS to_account_name
                             FROM tbl_finance_transfer t
                             JOIN tbl_finance_account a ON a.id = t.from_account_id AND a.company_id = t.company_id
                             JOIN tbl_finance_account b ON b.id = t.to_account_id AND b.company_id = t.company_id
                             WHERE t.company_id = $company_id AND t.is_deleted IN (0, 1)
                             ORDER BY t.transfer_date DESC, t.id DESC");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load transfers'];
        }
        break;

    // ── TRANSFER DELETE (soft) and reverse balance ────────────────────────────
    case 14:
        if ($transfer_id <= 0)          { $code = 400; $response = ['status' => 'error', 'message' => 'Transfer ID is required'];                        break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to delete transfers']; break; }

        mysqli_begin_transaction($sql);

        $oldResult = dbQ($sql, "SELECT from_account_id, to_account_id, amount FROM tbl_finance_transfer WHERE id = $transfer_id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1 FOR UPDATE");
        $oldData   = $oldResult ? mysqli_fetch_assoc($oldResult) : null;
        if (!$oldData) {
            mysqli_rollback($sql);
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Transfer not found'];
            break;
        }

        $from_account_id = (int)$oldData['from_account_id'];
        $to_account_id   = (int)$oldData['to_account_id'];
        $old_amount      = (float)$oldData['amount'];

        $fromUpdate     = dbQ($sql, "UPDATE tbl_finance_account SET current_balance = current_balance + $old_amount, updated_by = $employee_id WHERE id = $from_account_id AND company_id = $company_id");
        $toUpdate       = dbQ($sql, "UPDATE tbl_finance_account SET current_balance = current_balance - $old_amount, updated_by = $employee_id WHERE id = $to_account_id AND company_id = $company_id");
        $transferDelete = dbQ($sql, "UPDATE tbl_finance_transfer SET is_deleted = 2 WHERE id = $transfer_id AND company_id = $company_id");

        if ($fromUpdate && $toUpdate && $transferDelete) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'Transfer deleted and balances reversed'];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to reverse transfer'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Unsupported finance request type'];
        logError('finance', "Invalid request type: $type");
}

sendResponse('finance', $response, $code);
?>
