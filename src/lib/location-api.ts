export type LocationKind = "state" | "city" | "area";

export type StateRecord = {
  id: number;
  name: string;
  code: string;
  status: number;
};

export type CityRecord = {
  id: number;
  state_id: number;
  name: string;
  status: number;
};

export type AreaRecord = {
  id: number;
  state_id: number;
  city_id: number;
  name: string;
  pincode: string | null;
  status: number;
};

export type LocationRecord = StateRecord | CityRecord | AreaRecord;

type ApiResponse<T> = {
  status: "success" | "error";
  message?: string;
  data?: T;
};

const apiBaseUrl = (import.meta.env.VITE_API_URL || "").replace(/\/+$/, "");

async function request<T>(kind: LocationKind, payload: Record<string, unknown>) {
  if (!apiBaseUrl) throw new Error("VITE_API_URL is not configured.");

  let response: Response;
  try {
    response = await fetch(`${apiBaseUrl}/${kind}.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });
  } catch {
    throw new Error(`Could not connect to the ${kind} API. Check the API URL and server CORS settings.`);
  }

  const result = (await response.json().catch(() => null)) as ApiResponse<T> | null;
  if (!response.ok || !result || result.status !== "success") {
    throw new Error(result?.message || `${kind} request failed (${response.status}).`);
  }
  return result;
}

export const locationApi = {
  listStates: async () => (await request<StateRecord[]>("state", { type: 3 })).data ?? [],
  listCities: async (stateId?: number) => (await request<CityRecord[]>("city", { type: 3, ...(stateId ? { state_id: stateId } : {}) })).data ?? [],
  listAreas: async (filters: { state_id?: number; city_id?: number } = {}) => (await request<AreaRecord[]>("area", { type: 3, ...filters })).data ?? [],
  saveState: (record: Partial<StateRecord>, id?: number) => request<StateRecord>("state", { type: id ? 2 : 1, ...(id ? { id } : {}), name: record.name, code: record.code, status: record.status ?? 1 }),
  saveCity: (record: Partial<CityRecord>, id?: number) => request<CityRecord>("city", { type: id ? 2 : 1, ...(id ? { id } : {}), name: record.name, state_id: record.state_id, status: record.status ?? 1 }),
  saveArea: (record: Partial<AreaRecord>, id?: number) => request<AreaRecord>("area", { type: id ? 2 : 1, ...(id ? { id } : {}), name: record.name, state_id: record.state_id, city_id: record.city_id, pincode: record.pincode ?? "", status: record.status ?? 1 }),
  delete: (kind: LocationKind, id: number) => request<never>(kind, { type: 4, id }),
};
