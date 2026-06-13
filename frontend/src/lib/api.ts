import axios from "axios"

const api = axios.create({
  baseURL: "http://localhost:8000/api",
  headers: { Accept: "application/json" },
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    console.error("API Error:", error.response?.data || error.message)
    return Promise.reject(error)
  }
)

export interface RawMaterial {
  id: string
  name: string
  category: string
  categories?: Category[]
  unit_id?: string | null
  unit: string
  price_per_kg: string
  in_stock: boolean
  stock_qty?: string | number
  stock_alert_threshold?: string | number
  notes?: string | null
  supplier?: { name: string }
  supplier_id?: string | null
  created_at: string
}

export interface PriceHistory {
  id: string
  raw_material_id: string
  price_per_kg: string
  changed_at: string
  reason?: string
}

export interface PackagingMaterial {
  id: string
  name: string
  type: string
  category: string
  categories?: Category[]
  unit_price: string
  stock_qty: number
  created_at: string
}

export interface ProductFormula {
  id: string
  raw_material_id: string
  raw_material_name?: string
  percentage: number
}

export interface ProductPackaging {
  id: string
  packaging_material_id: string
  packaging_material_name?: string
  role: string
  quantity: number
}

export interface Product {
  id: string
  name: string
  category: string
  categories?: Category[]
  description?: string
  is_active: boolean
  unit_weight_g?: number | null
  units_per_carton?: number
  units_per_batch?: number | null
  batch_weight_kg?: number | null
  volume_ml?: number | null
  selling_price_retail?: number | null
  selling_price_wholesale?: number | null
  selling_price_carton?: number | null
  overhead_rate?: number | null
  stock_qty?: number
  notes?: string | null
  preparation_cost?: number | null
  filling_cost?: number | null
  welding_cost?: number | null
  packing_cost?: number | null
  energy_cost?: number | null
  labor_cost?: number | null
  transport_cost?: number | null
  other_costs?: number | null
  created_at: string
  formulas?: ProductFormula[]
  packaging_configs?: ProductPackaging[]
}

export interface ProductCost {
  id: string
  product_id: string
  raw_material_cost: string
  packaging_cost: string
  preparation_cost: string
  filling_cost: string
  welding_cost: string
  packing_cost: string
  overhead_amount: string
  overhead_rate: string
  labor_cost: string
  energy_cost: string
  transport_cost: string
  other_costs: string
  total_cost: string
  selling_price_retail_snapshot: string | null
  selling_price_wholesale_snapshot: string | null
  selling_price_carton_snapshot: string | null
  margin_retail_pct: string | null
  margin_wholesale_pct: string | null
  margin_carton_pct: string | null
  computed_at: string
}

export interface CostCalculation {
  id: string
  product_id: string
  raw_material_cost: string
  packaging_cost: string
  preparation_cost: string
  filling_cost: string
  welding_cost: string
  packing_cost: string
  overhead_amount: string
  overhead_rate: string
  labor_cost: string
  energy_cost: string
  transport_cost: string
  other_costs: string
  total_cost: string
  selling_price_retail_snapshot: string | null
  selling_price_wholesale_snapshot: string | null
  selling_price_carton_snapshot: string | null
  computed_at: string
}

export const rawMaterialsApi = {
  list: () => api.get<{ data: RawMaterial[] }>("/raw-materials"),
  get: (id: string) => api.get<{ data: RawMaterial }>(`/raw-materials/${id}`),
  create: (data: Partial<RawMaterial>) => api.post("/raw-materials", data),
  update: (id: string, data: Partial<RawMaterial>) => api.put(`/raw-materials/${id}`, data),
  delete: (id: string) => api.delete(`/raw-materials/${id}`),
  priceHistory: (id: string) => api.get<{ data: PriceHistory[] }>(`/raw-materials/${id}/price-history`),
}

export const packagingMaterialsApi = {
  list: () => api.get<{ data: PackagingMaterial[] }>("/packaging-materials"),
  get: (id: string) => api.get<{ data: PackagingMaterial }>(`/packaging-materials/${id}`),
  create: (data: Partial<PackagingMaterial>) => api.post("/packaging-materials", data),
  update: (id: string, data: Partial<PackagingMaterial>) => api.put(`/packaging-materials/${id}`, data),
  delete: (id: string) => api.delete(`/packaging-materials/${id}`),
}

export const productsApi = {
  list: () => api.get<{ data: Product[] }>("/products"),
  get: (id: string) => api.get<{ data: Product }>(`/products/${id}`),
  create: (data: Partial<Product>) => api.post("/products", data),
  update: (id: string, data: Partial<Product>) => api.put(`/products/${id}`, data),
  delete: (id: string) => api.delete(`/products/${id}`),
}

export const costsApi = {
  calculate: (productId: string) => api.post<CostCalculation>(`/products/${productId}/calculate-cost`),
  latest: (productId: string) => api.get<{ data: ProductCost }>(`/products/${productId}/costs/latest`),
}

export interface ProductionRunRawMaterialPivot {
  id: string
  raw_material_id: string
  planned_quantity_kg: number
  actual_quantity_kg: number | null
  unit_cost_at_planning: number
  unit_cost_at_execution: number | null
  raw_material?: { id: string; name: string }
}

export interface ProductionRun {
  id: string
  lot_number: string
  product_id: string
  product?: {
    id: string
    name: string
    packaging_configs?: ProductPackaging[]
    unit_weight_g?: number | null
    units_per_carton?: number
  }
  batch_kg: string
  units_produced: number | null
  cartons_produced: number | null
  production_date: string
  status: "planned" | "in_progress" | "completed" | "cancelled"
  actual_yield_pct: string | null
  notes: string | null
  created_at: string
  raw_materials?: ProductionRunRawMaterialPivot[]
}

export interface MaterialNeed {
  raw_material_id: string
  raw_material_name: string
  percentage: number
  quantity_kg: number
  current_price_per_kg: number
  estimated_cost: number
  stock_kg: number
}

export interface PackagingNeed {
  packaging_material_id: string
  packaging_material_name: string
  role: string
  quantity_per_unit: number
  total_quantity: number
  current_unit_price: number
  estimated_cost: number
  stock_qty: number
}

export interface PlanResult {
  product: { id: string; name: string }
  batch_kg: number
  units_produced?: number
  raw_material_needs: MaterialNeed[]
  packaging_needs?: PackagingNeed[]
  total_estimated_cost: number
}

export const productionRunsApi = {
  list: () => api.get<{ data: ProductionRun[] }>("/production-runs"),
  get: (id: string) => api.get<{ data: ProductionRun }>(`/production-runs/${id}`),
  create: (data: { product_id: string; batch_kg: number; production_date: string; notes?: string }) =>
    api.post<{ data: ProductionRun }>("/production-runs", data),
  update: (id: string, data: Partial<ProductionRun>) =>
    api.put<{ data: ProductionRun }>(`/production-runs/${id}`, data),
  delete: (id: string) => api.delete(`/production-runs/${id}`),
  plan: (productId: string, batchKg: number) =>
    api.post<{ data: PlanResult }>("/production-runs/plan", { product_id: productId, batch_kg: batchKg }),
  complete: (id: string, data: {
    units_produced: number
    cartons_produced?: number
    actual_yield_pct?: number
    actual_material_usage?: Record<string, number>
  }) => api.post<{ data: ProductionRun }>(`/production-runs/${id}/complete`, data),
}

export type SystemSettingsMap = Record<string, { value: string; type: string; description: string }>

export const settingsApi = {
  get: () => api.get<{ data: SystemSettingsMap }>("/settings"),
  update: (data: Record<string, string | number>) => api.put<{ data: SystemSettingsMap }>("/settings", data),
}

export interface Category {
  id: string
  name: string
  slug: string
  description?: string
  is_active: boolean
}

export interface Unit {
  id: string
  name: string
  symbol: string
  type: string
  is_active: boolean
}

export const categoriesApi = {
  list: () => api.get<{ data: Category[] }>("/categories"),
  create: (data: { name: string; description?: string }) => api.post<{ data: Category }>("/categories", data),
  update: (id: string, data: { name?: string; description?: string; is_active?: boolean }) =>
    api.put<{ data: Category }>(`/categories/${id}`, data),
  delete: (id: string) => api.delete(`/categories/${id}`),
}

export const unitsApi = {
  list: () => api.get<{ data: Unit[] }>("/units"),
  create: (data: { name: string; symbol: string; type?: string }) => api.post<{ data: Unit }>("/units", data),
}

export default api
