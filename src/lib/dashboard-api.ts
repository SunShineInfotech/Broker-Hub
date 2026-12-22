const apiBase=(import.meta.env["VITE_API_URL"]||"").replace(/\/+$/g,"");
export type DashboardData={
 summary:Record<string,number>;
 lead_funnel:{stage:string;count:number}[];
 today_followups:{id:number;scheduled_at:string;followup_type:number;customer_name:string;mobile:string;employee_name:string|null}[];
 today_tasks:{id:number;title:string;due_at:string;priority:number;task_status:number;employee_name:string|null}[];
 monthly_finance:{month:string;income:number;expense:number}[];
 property_status:{name:string;value:number}[];
 date:string;
};
export async function loadDashboard(company_id:number,employee_id:number):Promise<DashboardData>{
 if(!apiBase)throw new Error("VITE_API_URL is not configured");
 const response=await fetch(`${apiBase}/dashboard.php`,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({company_id,employee_id})});
 const result=await response.json().catch(()=>null);
 if(!response.ok||!result||result.status!=="success")throw new Error(result?.message||`Dashboard request failed (${response.status})`);
 return result.data as DashboardData;
}
