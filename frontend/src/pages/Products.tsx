import { useState, useEffect } from "react"
import { productsApi, costsApi, categoriesApi, rawMaterialsApi, packagingMaterialsApi, type Product, type ProductCost, type CostCalculation, type Category, type RawMaterial, type PackagingMaterial } from "../lib/api"
import { formatDZD, formatDate } from "../lib/utils"
import { Card, CardContent, CardHeader, CardTitle } from "../components/ui/card"
import { Button } from "../components/ui/button"
import { Input } from "../components/ui/input"
import { Label } from "../components/ui/label"
import { Badge } from "../components/ui/badge"
import { Loading } from "../components/ui/loading"
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "../components/ui/dialog"
import {
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from "../components/ui/tabs"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../components/ui/select"
import { Package, Calculator, Pencil, Search, RefreshCw, Plus, Trash2, ChevronDown, ChevronRight } from "lucide-react"

const ROLES = [
  { value: "primary_container", label: "Contenant principal" },
  { value: "cap", label: "Bouchon / couvercle" },
  { value: "label", label: "Étiquette" },
  { value: "box", label: "Boîte / carton individuel" },
  { value: "carton", label: "Carton d'expédition" },
  { value: "accessory", label: "Accessoire" },
  { value: "other", label: "Autre" },
]

function Products() {
  const [products, setProducts] = useState<Product[]>([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState("")
  const [costDialogOpen, setCostDialogOpen] = useState(false)
  const [selectedProduct, setSelectedProduct] = useState<Product | null>(null)
  const [costData, setCostData] = useState<CostCalculation | null>(null)
  const [latestCost, setLatestCost] = useState<ProductCost | null>(null)
  const [calculating, setCalculating] = useState(false)

  const [editOpen, setEditOpen] = useState(false)
  const [editProduct, setEditProduct] = useState<Product | null>(null)
  const [categories, setCategories] = useState<Category[]>([])
  const [selectedCatIds, setSelectedCatIds] = useState<string[]>([])
  const [editForm, setEditForm] = useState({
    name: "", description: "", volume_ml: "", units_per_carton: "24",
    unit_weight_g: "", cartons_per_batch: "1",
    batch_weight_kg: "100",
    selling_price_retail: "",
    selling_price_wholesale: "", selling_price_carton: "",
    overhead_rate: "0.045", stock_qty: "0", notes: "", is_active: true,
    preparation_cost: "", filling_cost: "", welding_cost: "", packing_cost: "",
    energy_cost: "", labor_cost: "", transport_cost: "", other_costs: "",
  })
  const [showProductionCosts, setShowProductionCosts] = useState(false)

  const [rawMaterials, setRawMaterials] = useState<RawMaterial[]>([])
  const [packagingMaterials, setPackagingMaterials] = useState<PackagingMaterial[]>([])
  const [formulas, setFormulas] = useState<{ raw_material_id: string; percentage: string }[]>([])
  const [packaging, setPackaging] = useState<{ packaging_material_id: string; role: string; quantity: string }[]>([])

  const filtered = products.filter((p) =>
    p.name.toLowerCase().includes(search.toLowerCase())
  )

  const load = () => {
    setLoading(true)
    Promise.all([
      productsApi.list(),
      categoriesApi.list(),
      rawMaterialsApi.list(),
      packagingMaterialsApi.list(),
    ]).then(([prodRes, catRes, rmRes, pmRes]) => {
      setProducts(prodRes.data.data)
      setCategories(catRes.data.data)
      setRawMaterials(rmRes.data.data)
      setPackagingMaterials(pmRes.data.data)
    }).finally(() => setLoading(false))
  }

  useEffect(() => { load() }, [])

  const openCostDialog = async (product: Product) => {
    setSelectedProduct(product)
    setCostDialogOpen(true)
    setCostData(null)
    setLatestCost(null)

    try {
      const res = await costsApi.latest(product.id)
      setLatestCost(res.data.data)
    } catch {
      // no latest cost yet
    }
  }

  const calculate = async () => {
    if (!selectedProduct) return
    setCalculating(true)
    try {
      const res = await costsApi.calculate(selectedProduct.id)
      setCostData(res.data.data)
    } finally {
      setCalculating(false)
    }
  }

  const openCreate = () => {
    setEditProduct(null)
    setEditForm({
      name: "", description: "", volume_ml: "", units_per_carton: "24",
      unit_weight_g: "", cartons_per_batch: "1",
      batch_weight_kg: "100",
      selling_price_retail: "",
      selling_price_wholesale: "", selling_price_carton: "",
      overhead_rate: "0.045", stock_qty: "0", notes: "", is_active: true,
      preparation_cost: "", filling_cost: "", welding_cost: "", packing_cost: "",
      energy_cost: "", labor_cost: "", transport_cost: "", other_costs: "",
    })
    setShowProductionCosts(false)
    setSelectedCatIds([])
    setFormulas([])
    setPackaging([])
    setEditOpen(true)
  }

  const openEdit = (product: Product) => {
    setEditProduct(product)
    const upc = product.units_per_carton ?? 24
    const uwg = product.unit_weight_g
    const bwk = product.batch_weight_kg
    let cartons = "1"
    if (upc && uwg && bwk) {
      cartons = Math.round(bwk / (upc * uwg / 1000)).toString()
    }
    setEditForm({
      name: product.name,
      description: product.description ?? "",
      volume_ml: product.volume_ml?.toString() ?? "",
      units_per_carton: upc.toString(),
      unit_weight_g: uwg?.toString() ?? "",
      cartons_per_batch: cartons,
      batch_weight_kg: bwk?.toString() ?? "100",
      selling_price_retail: product.selling_price_retail?.toString() ?? "",
      selling_price_wholesale: product.selling_price_wholesale?.toString() ?? "",
      selling_price_carton: product.selling_price_carton?.toString() ?? "",
      overhead_rate: product.overhead_rate?.toString() ?? "0.045",
      stock_qty: product.stock_qty?.toString() ?? "0",
      notes: product.notes ?? "",
      is_active: product.is_active,
      preparation_cost: product.preparation_cost?.toString() ?? "",
      filling_cost: product.filling_cost?.toString() ?? "",
      welding_cost: product.welding_cost?.toString() ?? "",
      packing_cost: product.packing_cost?.toString() ?? "",
      energy_cost: product.energy_cost?.toString() ?? "",
      labor_cost: product.labor_cost?.toString() ?? "",
      transport_cost: product.transport_cost?.toString() ?? "",
      other_costs: product.other_costs?.toString() ?? "",
    })
    setShowProductionCosts(false)
    setSelectedCatIds(product.categories?.map((c) => c.id) ?? [])
    setFormulas(product.formulas?.map((f) => ({ raw_material_id: f.raw_material_id, percentage: f.percentage.toString() })) ?? [])
    setPackaging(product.packaging_configs?.map((p) => ({
      packaging_material_id: p.packaging_material_id,
      role: p.role,
      quantity: p.quantity.toString(),
    })) ?? [])
    setEditOpen(true)
  }

  const saveProduct = async () => {
    const upc = Number(editForm.units_per_carton)
    const uwg = Number(editForm.unit_weight_g)
    const cartons = Number(editForm.cartons_per_batch)
    const batchWeightKg = uwg > 0 ? (cartons * upc * uwg) / 1000 : Number(editForm.batch_weight_kg)

    const payload: Record<string, unknown> = {
      name: editForm.name,
      description: editForm.description || null,
      volume_ml: editForm.volume_ml ? Number(editForm.volume_ml) : null,
      units_per_carton: upc,
      unit_weight_g: uwg || null,
      batch_weight_kg: batchWeightKg || null,
      selling_price_retail: editForm.selling_price_retail ? Number(editForm.selling_price_retail) : null,
      selling_price_wholesale: editForm.selling_price_wholesale ? Number(editForm.selling_price_wholesale) : null,
      selling_price_carton: editForm.selling_price_carton ? Number(editForm.selling_price_carton) : null,
      overhead_rate: editForm.overhead_rate ? Number(editForm.overhead_rate) : null,
      stock_qty: Number(editForm.stock_qty),
      notes: editForm.notes || null,
      is_active: editForm.is_active,
    }
    if (selectedCatIds.length > 0) payload.category_ids = selectedCatIds
    if (formulas.length > 0) {
      payload.formulas = formulas.map((f) => ({
        raw_material_id: f.raw_material_id,
        percentage: Number(f.percentage),
      }))
    }
    if (packaging.length > 0) {
      payload.packaging = packaging.map((p) => ({
        packaging_material_id: p.packaging_material_id,
        role: p.role,
        quantity: Number(p.quantity),
      }))
    }
    const costFields = [
      'preparation_cost', 'filling_cost', 'welding_cost', 'packing_cost',
      'energy_cost', 'labor_cost', 'transport_cost', 'other_costs',
    ]
    for (const field of costFields) {
      const val = (editForm as Record<string, string>)[field]
      if (val) payload[field] = Number(val)
    }
    if (editProduct) {
      await productsApi.update(editProduct.id, payload)
    } else {
      await productsApi.create(payload)
    }
    setEditOpen(false)
    load()
  }

  if (loading) return <Loading className="h-64" />

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold">Produits</h1>
          <p className="text-muted-foreground">{products.length} produits</p>
        </div>
        <Button onClick={openCreate}>
          <Package className="mr-2 h-4 w-4" /> Ajouter
        </Button>
      </div>

      <div className="relative">
        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
        <Input placeholder="Rechercher..." value={search} onChange={(e) => setSearch(e.target.value)} className="pl-10" />
      </div>

      <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        {filtered.map((product) => (
          <Card key={product.id} className="hover:shadow-md transition-shadow">
            <CardHeader>
              <div className="flex items-start justify-between">
                <div>
                  <CardTitle className="text-lg">{product.name}</CardTitle>
                  <p className="text-sm text-muted-foreground">
                    {product.categories?.length ? product.categories.map((c) => c.name).join(", ") : product.category}
                  </p>
                </div>
                <Package className="h-8 w-8 text-marron-500/40" />
              </div>
            </CardHeader>
            <CardContent>
              <div className="mb-4">
                <Badge variant={product.is_active ? "success" : "secondary"}>
                  {product.is_active ? "Actif" : "Inactif"}
                </Badge>
              </div>
              {product.description && (
                <p className="text-sm text-muted-foreground mb-4 line-clamp-2">{product.description}</p>
              )}
              <div className="flex gap-2">
                <Button variant="outline" size="sm" onClick={() => openCostDialog(product)}>
                  <Calculator className="mr-1 h-4 w-4" /> Coûts
                </Button>
                <Button variant="ghost" size="sm" onClick={() => openEdit(product)}>
                  <Pencil className="h-4 w-4" />
                </Button>
              </div>
            </CardContent>
          </Card>
        ))}
      </div>

      {/* Cost Dialog */}
      <Dialog open={costDialogOpen} onOpenChange={setCostDialogOpen}>
        <DialogContent className="max-w-lg">
          <DialogHeader>
            <DialogTitle>Calcul des coûts — {selectedProduct?.name}</DialogTitle>
          </DialogHeader>

          <Tabs defaultValue="calculate">
            <TabsList className="grid w-full grid-cols-2">
              <TabsTrigger value="calculate">Calculer</TabsTrigger>
              <TabsTrigger value="latest">Dernier calcul</TabsTrigger>
            </TabsList>

            <TabsContent value="calculate" className="space-y-4">
              <Button onClick={calculate} disabled={calculating} className="w-full">
                {calculating ? (
                  <>Calcul en cours...</>
                ) : (
                  <><RefreshCw className="mr-2 h-4 w-4" /> Calculer le prix de revient</>
                )}
              </Button>

              {costData && (
                <div className="space-y-2 rounded-lg border p-4 text-sm">
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Matières premières (batch)</span>
                    <span className="font-medium">{formatDZD(Number(costData.raw_material_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Frais généraux (batch)</span>
                    <span className="font-medium">{formatDZD(Number(costData.overhead_amount))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Emballage / unité</span>
                    <span className="font-medium">{formatDZD(Number(costData.packaging_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Préparation</span>
                    <span>{formatDZD(Number(costData.preparation_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Remplissage</span>
                    <span>{formatDZD(Number(costData.filling_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Soudure</span>
                    <span>{formatDZD(Number(costData.welding_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Mise en colis</span>
                    <span>{formatDZD(Number(costData.packing_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Énergie</span>
                    <span>{formatDZD(Number(costData.energy_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Main d'œuvre</span>
                    <span>{formatDZD(Number(costData.labor_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Transport</span>
                    <span>{formatDZD(Number(costData.transport_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Autres</span>
                    <span>{formatDZD(Number(costData.other_costs))}</span>
                  </div>
                  <div className="border-t pt-2 flex justify-between font-bold">
                    <span>Prix de revient / unité</span>
                    <span>{formatDZD(Number(costData.total_cost))}</span>
                  </div>
                  <div className="border-t pt-2 space-y-1">
                    {costData.selling_price_retail_snapshot && (
                      <div className="flex justify-between text-sm">
                        <span>Prix retail (détail)</span>
                        <span className="text-emerald-600 font-medium">
                          {formatDZD(Number(costData.selling_price_retail_snapshot))}
                        </span>
                      </div>
                    )}
                    {costData.selling_price_wholesale_snapshot && (
                      <div className="flex justify-between text-sm">
                        <span>Prix grossiste</span>
                        <span className="text-blue-600 font-medium">
                          {formatDZD(Number(costData.selling_price_wholesale_snapshot))}
                        </span>
                      </div>
                    )}
                    {costData.selling_price_carton_snapshot && (
                      <div className="flex justify-between text-sm">
                        <span>Prix carton</span>
                        <span className="text-amber-600 font-medium">
                          {formatDZD(Number(costData.selling_price_carton_snapshot))}
                        </span>
                      </div>
                    )}
                  </div>
                </div>
              )}
            </TabsContent>

            <TabsContent value="latest">
              {latestCost ? (
                <div className="space-y-2 rounded-lg border p-4 text-sm">
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Emballage / unité</span>
                    <span className="font-medium">{formatDZD(Number(latestCost.packaging_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Préparation</span>
                    <span>{formatDZD(Number(latestCost.preparation_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Remplissage</span>
                    <span>{formatDZD(Number(latestCost.filling_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Soudure</span>
                    <span>{formatDZD(Number(latestCost.welding_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Mise en colis</span>
                    <span>{formatDZD(Number(latestCost.packing_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Énergie</span>
                    <span>{formatDZD(Number(latestCost.energy_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Main d'œuvre</span>
                    <span>{formatDZD(Number(latestCost.labor_cost))}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-muted-foreground">Transport</span>
                    <span>{formatDZD(Number(latestCost.transport_cost))}</span>
                  </div>
                  <div className="border-t pt-2 flex justify-between font-bold">
                    <span>Prix de revient / unité</span>
                    <span className="text-lg">{formatDZD(Number(latestCost.total_cost))}</span>
                  </div>
                  {latestCost.selling_price_retail_snapshot && (
                    <div className="flex justify-between text-sm">
                      <span>Prix retail</span>
                      <span className="text-emerald-600">{formatDZD(Number(latestCost.selling_price_retail_snapshot))}</span>
                    </div>
                  )}
                  {latestCost.selling_price_wholesale_snapshot && (
                    <div className="flex justify-between text-sm">
                      <span>Prix grossiste</span>
                      <span className="text-blue-600">{formatDZD(Number(latestCost.selling_price_wholesale_snapshot))}</span>
                    </div>
                  )}
                  {latestCost.selling_price_carton_snapshot && (
                    <div className="flex justify-between text-sm">
                      <span>Prix carton</span>
                      <span className="text-amber-600">{formatDZD(Number(latestCost.selling_price_carton_snapshot))}</span>
                    </div>
                  )}
                  <p className="text-xs text-muted-foreground mt-2">
                    Calculé le {formatDate(latestCost.computed_at)}
                  </p>
                </div>
              ) : (
                <p className="text-muted-foreground text-sm py-4 text-center">
                  Aucun calcul enregistré. Lancez un calcul.
                </p>
              )}
            </TabsContent>
          </Tabs>
        </DialogContent>
      </Dialog>

      {/* Product Form Dialog */}
      <Dialog open={editOpen} onOpenChange={setEditOpen}>
        <DialogContent className="max-w-lg max-h-[85vh] overflow-y-auto">
          <DialogHeader>
            <DialogTitle>{editProduct ? "Modifier" : "Ajouter"} un produit</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div className="grid grid-cols-2 gap-4">
              <div className="col-span-2">
                <Label>Nom *</Label>
                <Input value={editForm.name} onChange={(e) => setEditForm({ ...editForm, name: e.target.value })} />
              </div>
              <div className="col-span-2">
                <Label>Description</Label>
                <Input value={editForm.description} onChange={(e) => setEditForm({ ...editForm, description: e.target.value })} />
              </div>
            </div>

            <div>
              <div className="flex items-center justify-between">
                <Label>Catégories</Label>
                <button
                  type="button"
                  onClick={() => {
                    const name = prompt("Nouvelle catégorie :")
                    if (name) {
                      categoriesApi.create({ name }).then((res) => {
                        setCategories([...categories, res.data.data])
                        setSelectedCatIds([...selectedCatIds, res.data.data.id])
                      })
                    }
                  }}
                  className="text-xs text-marron-500 hover:text-marron-700 font-medium"
                >
                  + Nouvelle
                </button>
              </div>
              <div className="flex flex-wrap gap-1.5 mt-1">
                {categories.map((c) => {
                  const isOn = selectedCatIds.includes(c.id)
                  return (
                    <button
                      key={c.id}
                      type="button"
                      onClick={() =>
                        setSelectedCatIds(
                          isOn ? selectedCatIds.filter((id) => id !== c.id) : [...selectedCatIds, c.id])
                      }
                      className={`px-2.5 py-1 rounded-full text-xs font-medium border transition-colors ${
                        isOn
                          ? "bg-marron-500 text-white border-marron-500"
                          : "bg-background text-muted-foreground border-input hover:border-marron-300"
                      }`}
                    >
                      {c.name}
                    </button>
                  )
                })}
              </div>
            </div>

            <div className="grid grid-cols-3 gap-4">
              <div>
                <Label>Volume (ml)</Label>
                <Input type="number" value={editForm.volume_ml} onChange={(e) => setEditForm({ ...editForm, volume_ml: e.target.value })} />
              </div>
              <div>
                <Label>Unités / carton *</Label>
                <Input type="number" value={editForm.units_per_carton} onChange={(e) => setEditForm({ ...editForm, units_per_carton: e.target.value })} />
              </div>
              <div>
                <Label>Poids unité (g)</Label>
                <Input type="number" step="0.1" value={editForm.unit_weight_g} onChange={(e) => setEditForm({ ...editForm, unit_weight_g: e.target.value })} />
              </div>
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label>Cartons par lot</Label>
                <Input type="number" value={editForm.cartons_per_batch} onChange={(e) => setEditForm({ ...editForm, cartons_per_batch: e.target.value })} />
                {(() => {
                  const c = Number(editForm.cartons_per_batch)
                  const u = Number(editForm.units_per_carton)
                  const w = Number(editForm.unit_weight_g)
                  if (c > 0 && u > 0 && w > 0) {
                    const kg = (c * u * w) / 1000
                    return <p className="text-xs text-muted-foreground mt-1">~{kg.toFixed(3)} kg/lot</p>
                  }
                  return null
                })()}
              </div>
              <div>
                <Label>Frais généraux (%)</Label>
                <Input type="number" step="0.001" value={editForm.overhead_rate} onChange={(e) => setEditForm({ ...editForm, overhead_rate: e.target.value })} />
              </div>
            </div>

            {/* Matières premières */}
            <div className="border rounded-lg p-3">
              <div className="flex items-center justify-between mb-2">
                <Label className="font-semibold">Matières premières</Label>
                <Button type="button" variant="outline" size="sm" onClick={() =>
                  setFormulas([...formulas, { raw_material_id: "", percentage: "0" }])
                }>
                  <Plus className="h-3 w-3 mr-1" /> Ajouter
                </Button>
              </div>
              {formulas.length === 0 && (
                <p className="text-xs text-muted-foreground">Aucune matière première. Ajoutez au moins une.</p>
              )}
              {formulas.map((f, i) => (
                <div key={i} className="flex gap-2 items-start mb-2">
                  <div className="flex-1">
                    <select
                      value={f.raw_material_id}
                      onChange={(e) => {
                        const copy = [...formulas]
                        copy[i] = { ...copy[i], raw_material_id: e.target.value }
                        setFormulas(copy)
                      }}
                      className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                    >
                      <option value="">Sélectionner...</option>
                      {rawMaterials.map((rm) => (
                        <option key={rm.id} value={rm.id}>{rm.name} ({rm.price_per_kg} DA/kg)</option>
                      ))}
                    </select>
                  </div>
                  <div className="w-20">
                    <Input
                      type="number"
                      step="0.01"
                      placeholder="%"
                      value={f.percentage}
                      onChange={(e) => {
                        const copy = [...formulas]
                        copy[i] = { ...copy[i], percentage: e.target.value }
                        setFormulas(copy)
                      }}
                    />
                  </div>
                  <Button type="button" variant="ghost" size="icon" className="h-9 w-9 shrink-0 text-destructive" onClick={() =>
                    setFormulas(formulas.filter((_, j) => j !== i))
                  }>
                    <Trash2 className="h-4 w-4" />
                  </Button>
                </div>
              ))}
            </div>

            <div className="grid grid-cols-3 gap-4">
              <div>
                <Label>Prix retail</Label>
                <Input type="number" step="0.01" value={editForm.selling_price_retail} onChange={(e) => setEditForm({ ...editForm, selling_price_retail: e.target.value })} />
              </div>
              <div>
                <Label>Prix grossiste</Label>
                <Input type="number" step="0.01" value={editForm.selling_price_wholesale} onChange={(e) => setEditForm({ ...editForm, selling_price_wholesale: e.target.value })} />
              </div>
              <div>
                <Label>Prix carton</Label>
                <Input type="number" step="0.01" value={editForm.selling_price_carton} onChange={(e) => setEditForm({ ...editForm, selling_price_carton: e.target.value })} />
              </div>
            </div>

            {/* Emballages */}
            <div className="border rounded-lg p-3">
              <div className="flex items-center justify-between mb-2">
                <Label className="font-semibold">Emballages</Label>
                <Button type="button" variant="outline" size="sm" onClick={() =>
                  setPackaging([...packaging, { packaging_material_id: "", role: "primary_container", quantity: "1" }])
                }>
                  <Plus className="h-3 w-3 mr-1" /> Ajouter
                </Button>
              </div>
              {packaging.length === 0 && (
                <p className="text-xs text-muted-foreground">Aucun emballage. Ajoutez au moins un.</p>
              )}
              {packaging.map((pkg, i) => (
                <div key={i} className="flex gap-2 items-start mb-2">
                  <div className="flex-1">
                    <select
                      value={pkg.packaging_material_id}
                      onChange={(e) => {
                        const copy = [...packaging]
                        copy[i] = { ...copy[i], packaging_material_id: e.target.value }
                        setPackaging(copy)
                      }}
                      className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                    >
                      <option value="">Sélectionner...</option>
                      {packagingMaterials.map((pm) => (
                        <option key={pm.id} value={pm.id}>{pm.name} ({pm.unit_price} DA)</option>
                      ))}
                    </select>
                  </div>
                  <div className="w-24">
                    <select
                      value={pkg.role}
                      onChange={(e) => {
                        const copy = [...packaging]
                        copy[i] = { ...copy[i], role: e.target.value }
                        setPackaging(copy)
                      }}
                      className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                    >
                      {ROLES.map((r) => (
                        <option key={r.value} value={r.value}>{r.label}</option>
                      ))}
                    </select>
                  </div>
                  <div className="w-16">
                    <Input
                      type="number"
                      step="1"
                      placeholder="Qté"
                      value={pkg.quantity}
                      onChange={(e) => {
                        const copy = [...packaging]
                        copy[i] = { ...copy[i], quantity: e.target.value }
                        setPackaging(copy)
                      }}
                    />
                  </div>
                  <Button type="button" variant="ghost" size="icon" className="h-9 w-9 shrink-0 text-destructive" onClick={() =>
                    setPackaging(packaging.filter((_, j) => j !== i))
                  }>
                    <Trash2 className="h-4 w-4" />
                  </Button>
                </div>
              ))}
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label>Stock</Label>
                <Input type="number" value={editForm.stock_qty} onChange={(e) => setEditForm({ ...editForm, stock_qty: e.target.value })} />
              </div>
              <div className="flex items-end pb-2">
                <label className="flex items-center gap-2 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={editForm.is_active}
                    onChange={(e) => setEditForm({ ...editForm, is_active: e.target.checked })}
                    className="h-4 w-4 rounded border-gray-300 text-marron-500 focus:ring-marron-500"
                  />
                  <span className="text-sm font-medium">Produit actif</span>
                </label>
              </div>
            </div>

            <div>
              <Label>Notes</Label>
              <Input value={editForm.notes} onChange={(e) => setEditForm({ ...editForm, notes: e.target.value })} />
            </div>

            {/* Coûts de production */}
            <div className="border rounded-lg">
              <button
                type="button"
                onClick={() => setShowProductionCosts(!showProductionCosts)}
                className="flex items-center justify-between w-full px-3 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors"
              >
                <span>Coûts de production (/unité)</span>
                {showProductionCosts ? <ChevronDown className="h-4 w-4" /> : <ChevronRight className="h-4 w-4" />}
              </button>
              {showProductionCosts && (
                <div className="px-3 pb-3 grid grid-cols-2 gap-3">
                  <div>
                    <Label className="text-xs">Préparation</Label>
                    <Input type="number" step="0.01" value={editForm.preparation_cost} onChange={(e) => setEditForm({ ...editForm, preparation_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Remplissage</Label>
                    <Input type="number" step="0.01" value={editForm.filling_cost} onChange={(e) => setEditForm({ ...editForm, filling_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Soudure</Label>
                    <Input type="number" step="0.01" value={editForm.welding_cost} onChange={(e) => setEditForm({ ...editForm, welding_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Mise en colis</Label>
                    <Input type="number" step="0.01" value={editForm.packing_cost} onChange={(e) => setEditForm({ ...editForm, packing_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Énergie</Label>
                    <Input type="number" step="0.01" value={editForm.energy_cost} onChange={(e) => setEditForm({ ...editForm, energy_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Main d'œuvre</Label>
                    <Input type="number" step="0.01" value={editForm.labor_cost} onChange={(e) => setEditForm({ ...editForm, labor_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Transport</Label>
                    <Input type="number" step="0.01" value={editForm.transport_cost} onChange={(e) => setEditForm({ ...editForm, transport_cost: e.target.value })} />
                  </div>
                  <div>
                    <Label className="text-xs">Autres</Label>
                    <Input type="number" step="0.01" value={editForm.other_costs} onChange={(e) => setEditForm({ ...editForm, other_costs: e.target.value })} />
                  </div>
                </div>
              )}
            </div>

            <Button onClick={saveProduct} className="w-full" disabled={!editForm.name}>
              {editProduct ? "Enregistrer" : "Créer le produit"}
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  )
}

export { Products }
