import { useState, useEffect } from "react"
import {
  productionRunsApi,
  productsApi,
  type ProductionRun,
  type Product,
  type PlanResult,
} from "../lib/api"
import { formatDate } from "../lib/utils"
import { Card, CardContent } from "../components/ui/card"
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
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../components/ui/select"
import { Plus, Play, CheckCircle2, Search, Eye, FlaskConical, XCircle } from "lucide-react"

const roleLabels: Record<string, string> = {
  primary_container: "Flacon",
  cap: "Bouchon",
  label: "Étiquette",
  box: "Boîte",
  carton: "Carton",
  accessory: "Accessoire",
  other: "Autre",
}

const formatPrice = (v: number | string): string =>
  Number(v).toLocaleString("fr-DZ", { minimumFractionDigits: 2, maximumFractionDigits: 2 })

const statusLabels: Record<string, { label: string; variant: "secondary" | "default" | "success" | "destructive" }> = {
  planned: { label: "Planifié", variant: "secondary" },
  in_progress: { label: "En cours", variant: "default" },
  completed: { label: "Terminé", variant: "success" },
  cancelled: { label: "Annulé", variant: "destructive" },
}

function ProductionRuns() {
  const [runs, setRuns] = useState<ProductionRun[]>([])
  const [products, setProducts] = useState<Product[]>([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState("")

  const [createOpen, setCreateOpen] = useState(false)
  const [selectedProductId, setSelectedProductId] = useState("")
  const [selectedProduct, setSelectedProduct] = useState<Product | null>(null)
  const [batchKg, setBatchKg] = useState("100")
  const [cartons, setCartons] = useState("")
  const [autoSync, setAutoSync] = useState(true)
  const [prodDate, setProdDate] = useState("")
  const [notes, setNotes] = useState("")
  const [planResult, setPlanResult] = useState<PlanResult | null>(null)
  const [planning, setPlanning] = useState(false)

  const [completeOpen, setCompleteOpen] = useState(false)
  const [completeRun, setCompleteRun] = useState<ProductionRun | null>(null)
  const [unitsProduced, setUnitsProduced] = useState("")
  const [cartonsProduced, setCartonsProduced] = useState("")
  const [actualYield, setActualYield] = useState("")

  const [detailOpen, setDetailOpen] = useState(false)
  const [detailRun, setDetailRun] = useState<ProductionRun | null>(null)

  const filtered = runs.filter((r) =>
    r.lot_number.toLowerCase().includes(search.toLowerCase()) ||
    r.product?.name?.toLowerCase().includes(search.toLowerCase())
  )

  const load = () => {
    setLoading(true)
    Promise.all([
      productionRunsApi.list(),
      productsApi.list(),
    ]).then(([runsRes, prodRes]) => {
      setRuns(runsRes.data.data)
      setProducts(prodRes.data.data)
    }).finally(() => setLoading(false))
  }

  useEffect(() => { load() }, [])

  const openCreate = () => {
    setSelectedProductId("")
    setSelectedProduct(null)
    setBatchKg("100")
    setCartons("")
    setAutoSync(true)
    setProdDate(new Date().toISOString().split("T")[0])
    setNotes("")
    setPlanResult(null)
    setCreateOpen(true)
  }

  const handlePlan = async () => {
    if (!selectedProductId || !batchKg) return
    setPlanning(true)
    try {
      const res = await productionRunsApi.plan(selectedProductId, Number(batchKg))
      setPlanResult(res.data.data)
    } finally {
      setPlanning(false)
    }
  }

  const handleCreate = async () => {
    if (!planResult) return
    await productionRunsApi.create({
      product_id: selectedProductId,
      batch_kg: Number(batchKg),
      production_date: prodDate,
      notes: notes || undefined,
    })
    setCreateOpen(false)
    load()
  }

  const openComplete = (run: ProductionRun) => {
    setCompleteRun(run)
    setUnitsProduced("")
    setCartonsProduced("")
    setActualYield("")
    setCompleteOpen(true)
  }

  const handleComplete = async () => {
    if (!completeRun) return
    await productionRunsApi.complete(completeRun.id, {
      units_produced: Number(unitsProduced),
      cartons_produced: cartonsProduced ? Number(cartonsProduced) : undefined,
      actual_yield_pct: actualYield ? Number(actualYield) : undefined,
    })
    setCompleteOpen(false)
    load()
  }

  const openDetail = async (run: ProductionRun) => {
    const res = await productionRunsApi.get(run.id)
    setDetailRun(res.data.data)
    setDetailOpen(true)
  }

  const cancelRun = async (run: ProductionRun) => {
    if (confirm(`Annuler l'ordre ${run.lot_number} ? Le stock réservé sera restitué.`)) {
      await productionRunsApi.delete(run.id)
      load()
    }
  }

  const updateStatus = async (run: ProductionRun, status: string) => {
    await productionRunsApi.update(run.id, { status } as any)
    load()
  }

  if (loading) return <Loading className="h-64" />

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold">Production</h1>
          <p className="text-muted-foreground">{runs.length} ordres de production</p>
        </div>
        <Button onClick={openCreate}>
          <Plus className="mr-2 h-4 w-4" /> Nouvel ordre
        </Button>
      </div>

      <div className="relative">
        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
        <Input placeholder="Rechercher par lot ou produit..." value={search} onChange={(e) => setSearch(e.target.value)} className="pl-10" />
      </div>

      <Card>
        <CardContent className="p-0">
          <table className="w-full">
            <thead>
              <tr className="border-b text-left text-sm font-medium text-muted-foreground">
                <th className="px-4 py-3">Lot</th>
                <th className="px-4 py-3">Produit</th>
                <th className="px-4 py-3">Lot (kg)</th>
                <th className="px-4 py-3">Statut</th>
                <th className="px-4 py-3">Date</th>
                <th className="px-4 py-3">Unités</th>
                <th className="px-4 py-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              {filtered.map((r) => {
                const st = statusLabels[r.status] || { label: r.status, variant: "secondary" }
                return (
                  <tr key={r.id} className="border-b last:border-0 hover:bg-muted/50">
                    <td className="px-4 py-3 font-mono text-sm">{r.lot_number}</td>
                    <td className="px-4 py-3 font-medium">{r.product?.name || "-"}</td>
                    <td className="px-4 py-3">{r.batch_kg}</td>
                    <td className="px-4 py-3">
                      <Badge variant={st.variant}>{st.label}</Badge>
                    </td>
                    <td className="px-4 py-3">{formatDate(r.production_date)}</td>
                    <td className="px-4 py-3">{r.units_produced ?? "-"}</td>
                    <td className="px-4 py-3">
                      <div className="flex gap-1">
                        <Button variant="ghost" size="icon" onClick={() => openDetail(r)} title="Détails">
                          <Eye className="h-4 w-4" />
                        </Button>
                        {r.status === "planned" && (
                          <>
                            <Button variant="ghost" size="icon" onClick={() => updateStatus(r, "in_progress")} title="Démarrer">
                              <Play className="h-4 w-4 text-emerald-600" />
                            </Button>
                            <Button variant="ghost" size="icon" onClick={() => cancelRun(r)} title="Annuler">
                              <XCircle className="h-4 w-4 text-red-500" />
                            </Button>
                          </>
                        )}
                        {r.status === "in_progress" && (
                          <Button variant="ghost" size="icon" onClick={() => openComplete(r)} title="Terminer">
                            <CheckCircle2 className="h-4 w-4 text-blue-600" />
                          </Button>
                        )}
                      </div>
                    </td>
                  </tr>
                )
              })}
            </tbody>
          </table>
        </CardContent>
      </Card>

      {/* Create Dialog */}
      <Dialog open={createOpen} onOpenChange={setCreateOpen}>
        <DialogContent className="max-w-lg">
          <DialogHeader>
            <DialogTitle>Nouvel ordre de production</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <Label>Produit</Label>
              <Select value={selectedProductId} onValueChange={(v) => {
                setSelectedProductId(v); setPlanResult(null)
                const prod = products.find(p => p.id === v) ?? null
                setSelectedProduct(prod)
                if (prod?.unit_weight_g && prod?.units_per_carton) {
                  setAutoSync(true)
                  setCartons("1")
                }
              }}>
                <SelectTrigger><SelectValue placeholder="Sélectionner un produit" /></SelectTrigger>
                <SelectContent>
                  {products.filter(p => p.is_active && p.formulas && p.formulas.length > 0).map((p) => (
                    <SelectItem key={p.id} value={p.id}>{p.name}</SelectItem>
                  ))}
                  {products.filter(p => p.is_active && (!p.formulas || p.formulas.length === 0)).length > 0 && (
                    <div className="px-2 py-1.5 text-xs text-muted-foreground border-t mt-1 pt-1">
                      {products.filter(p => p.is_active && (!p.formulas || p.formulas.length === 0)).length} produit(s) sans formule (non disponibles)
                    </div>
                  )}
                </SelectContent>
              </Select>
            </div>
            <div className="grid grid-cols-3 gap-4">
              <div>
                <Label>Cartons</Label>
                <Input type="number" value={cartons} placeholder={selectedProduct?.unit_weight_g ? "0" : "N/A"} onChange={(e) => {
                  const v = e.target.value
                  setCartons(v)
                  if (v && selectedProduct?.unit_weight_g && selectedProduct?.units_per_carton) {
                    setBatchKg(String((Number(v) * selectedProduct.units_per_carton * selectedProduct.unit_weight_g) / 1000))
                  }
                  setPlanResult(null)
                }} />
              </div>
              <div>
                <Label>Lot (kg)</Label>
                <Input type="number" value={batchKg} onChange={(e) => {
                  setBatchKg(e.target.value)
                  setPlanResult(null)
                }} />
              </div>
              <div>
                <Label>Date production</Label>
                <Input type="date" value={prodDate} onChange={(e) => setProdDate(e.target.value)} />
              </div>
            </div>
            {selectedProduct?.unit_weight_g && selectedProduct?.units_per_carton && cartons && (
              <p className="text-xs text-muted-foreground">
                {cartons} carton(s) × {selectedProduct.units_per_carton} unités × {selectedProduct.unit_weight_g}g = {batchKg} kg
              </p>
            )}
            <div>
              <Label>Notes</Label>
              <Input value={notes} onChange={(e) => setNotes(e.target.value)} />
            </div>

            <Button onClick={handlePlan} disabled={!selectedProductId || !batchKg || planning} className="w-full" variant="secondary">
              {planning ? "Calcul en cours..." : "Calculer les besoins matières"}
            </Button>

            {planResult && (
              <div className="rounded-lg border p-4 space-y-3">
                <h4 className="font-medium text-sm">Besoins — {planResult.product.name}</h4>
                {planResult.units_produced && (
                  <p className="text-xs text-muted-foreground">{planResult.units_produced} unités à produire</p>
                )}

                  {/* Matières premières */}
                  <div>
                    <h5 className="text-xs font-semibold text-muted-foreground uppercase mb-1">Matières premières</h5>
                    <table className="w-full text-sm">
                      <thead>
                        <tr className="border-b text-left text-muted-foreground">
                          <th className="py-1 pr-2">Matière</th>
                          <th className="py-1 pr-2 text-right">Qté (kg)</th>
                          <th className="py-1 pr-2 text-right">Stock</th>
                          <th className="py-1 text-right">Coût</th>
                        </tr>
                      </thead>
                      <tbody>
                        {planResult.raw_material_needs.map((n, i) => {
                          const shortage = n.stock_kg < n.quantity_kg
                          return (
                            <tr key={i} className={`border-b last:border-0 ${shortage ? 'bg-red-50 dark:bg-red-950/20' : ''}`}>
                              <td className="py-1 pr-2">{n.raw_material_name}</td>
                              <td className="py-1 pr-2 text-right">{n.quantity_kg}</td>
                              <td className={`py-1 pr-2 text-right ${shortage ? 'text-red-600 font-medium' : 'text-green-600'}`}>
                                {n.stock_kg}
                                {shortage && <span className="ml-1 text-xs">(manque {Math.abs(n.stock_kg - n.quantity_kg).toFixed(2)})</span>}
                              </td>
                              <td className="py-1 text-right">{formatPrice(n.estimated_cost)} DZD</td>
                            </tr>
                          )
                        })}
                      {planResult.raw_material_needs.length === 0 && (
                        <tr><td colSpan={3} className="py-1 text-muted-foreground text-xs">Aucune matière première</td></tr>
                      )}
                    </tbody>
                  </table>
                </div>

                {/* Emballages */}
                {planResult.packaging_needs && planResult.packaging_needs.length > 0 && (
                  <div>
                    <h5 className="text-xs font-semibold text-muted-foreground uppercase mb-1">Emballages</h5>
                    <table className="w-full text-sm">
                      <thead>
                        <tr className="border-b text-left text-muted-foreground">
                          <th className="py-1 pr-2">Emballage</th>
                          <th className="py-1 pr-2 text-right">Qté</th>
                          <th className="py-1 pr-2 text-right">Stock</th>
                          <th className="py-1 text-right">Coût</th>
                        </tr>
                      </thead>
                      <tbody>
                        {planResult.packaging_needs.map((p, i) => {
                          const shortage = p.stock_qty < p.total_quantity
                          return (
                            <tr key={i} className={`border-b last:border-0 ${shortage ? 'bg-red-50 dark:bg-red-950/20' : ''}`}>
                              <td className="py-1 pr-2">{p.packaging_material_name}</td>
                              <td className="py-1 pr-2 text-right">{p.total_quantity}</td>
                              <td className={`py-1 pr-2 text-right ${shortage ? 'text-red-600 font-medium' : 'text-green-600'}`}>
                                {p.stock_qty}
                                {shortage && <span className="ml-1 text-xs">(manque {Math.abs(p.stock_qty - p.total_quantity)})</span>}
                              </td>
                              <td className="py-1 text-right">{formatPrice(p.estimated_cost)} DZD</td>
                            </tr>
                          )
                        })}
                      </tbody>
                    </table>
                  </div>
                )}

                <div className="flex justify-between font-medium pt-2 border-t">
                  <span>Coût estimé total</span>
                  <span>{formatPrice(planResult.total_estimated_cost)} DZD</span>
                </div>
                <Button onClick={handleCreate} className="w-full">
                  <FlaskConical className="mr-2 h-4 w-4" /> Lancer la production
                </Button>
              </div>
            )}
          </div>
        </DialogContent>
      </Dialog>

      {/* Complete Dialog */}
      <Dialog open={completeOpen} onOpenChange={setCompleteOpen}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>Terminer — {completeRun?.lot_number}</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <Label>Unités produites *</Label>
              <Input type="number" value={unitsProduced} onChange={(e) => setUnitsProduced(e.target.value)} />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label>Cartons</Label>
                <Input type="number" value={cartonsProduced} onChange={(e) => setCartonsProduced(e.target.value)} />
              </div>
              <div>
                <Label>Rendement (%)</Label>
                <Input type="number" value={actualYield} onChange={(e) => setActualYield(e.target.value)} />
              </div>
            </div>
            <Button onClick={handleComplete} disabled={!unitsProduced} className="w-full">
              <CheckCircle2 className="mr-2 h-4 w-4" /> Valider la production
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* Detail Dialog */}
      <Dialog open={detailOpen} onOpenChange={setDetailOpen}>
        <DialogContent className="max-w-xl">
          <DialogHeader>
            <DialogTitle>Détail — {detailRun?.lot_number}</DialogTitle>
          </DialogHeader>
          {detailRun && (
            <div className="space-y-4">
              <div className="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span className="text-muted-foreground">Produit</span>
                  <p className="font-medium">{detailRun.product?.name}</p>
                </div>
                <div>
                  <span className="text-muted-foreground">Statut</span>
                  <div><Badge variant={statusLabels[detailRun.status]?.variant}>{statusLabels[detailRun.status]?.label}</Badge></div>
                </div>
                <div>
                  <span className="text-muted-foreground">Lot (kg)</span>
                  <p>{detailRun.batch_kg}</p>
                </div>
                <div>
                  <span className="text-muted-foreground">Date</span>
                  <p>{formatDate(detailRun.production_date)}</p>
                </div>
                {(() => {
                  const bg = Number(detailRun.batch_kg)
                  const ug = detailRun.product?.unit_weight_g
                  const upc = detailRun.product?.units_per_carton
                  const units = ug ? Math.floor((bg * 1000) / ug) : null
                  const cartons = units && upc ? Math.floor(units / upc) : null
                  return (
                    <>
                      <div>
                        <span className="text-muted-foreground">Unités estimées</span>
                        <p>{detailRun.units_produced ?? units ?? "-"}</p>
                      </div>
                      <div>
                        <span className="text-muted-foreground">Cartons estimés</span>
                        <p>{detailRun.cartons_produced ?? cartons ?? "-"}</p>
                      </div>
                      {ug && <div>
                        <span className="text-muted-foreground">Unités/carton</span>
                        <p>{upc ?? "-"}</p>
                      </div>}
                    </>
                  )
                })()}
              </div>

              {detailRun.notes && (
                <div className="text-sm">
                  <span className="text-muted-foreground">Notes</span>
                  <p>{detailRun.notes}</p>
                </div>
              )}

              {detailRun.raw_materials && detailRun.raw_materials.length > 0 && (
                <div>
                  <h4 className="text-sm font-semibold text-muted-foreground uppercase mb-2">Matières premières planifiées</h4>
                  <table className="w-full text-sm">
                    <thead>
                      <tr className="border-b text-left text-muted-foreground">
                        <th className="py-1 pr-2">Matière</th>
                        <th className="py-1 pr-2 text-right">Qté (kg)</th>
                        <th className="py-1 pr-2 text-right">Prix/kg</th>
                        <th className="py-1 text-right">Total</th>
                      </tr>
                    </thead>
                    <tbody>
                      {detailRun.raw_materials.map((rm) => (
                        <tr key={rm.id} className="border-b last:border-0">
                          <td className="py-1 pr-2">{rm.raw_material?.name}</td>
                          <td className="py-1 pr-2 text-right">{rm.planned_quantity_kg}</td>
                          <td className="py-1 pr-2 text-right">{formatPrice(rm.unit_cost_at_planning)} DZD</td>
                          <td className="py-1 text-right">{formatPrice(rm.planned_quantity_kg * rm.unit_cost_at_planning)} DZD</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              )}

              {detailRun.product?.packaging_configs && detailRun.product.packaging_configs.length > 0 && (
                <div>
                  <h4 className="text-sm font-semibold text-muted-foreground uppercase mb-2">Emballages</h4>
                  <table className="w-full text-sm">
                    <thead>
                      <tr className="border-b text-left text-muted-foreground">
                        <th className="py-1 pr-2">Emballage</th>
                        <th className="py-1 pr-2">Rôle</th>
                        <th className="py-1 text-right">Qté/unité</th>
                      </tr>
                    </thead>
                    <tbody>
                      {detailRun.product.packaging_configs.map((pc) => (
                        <tr key={pc.id} className="border-b last:border-0">
                          <td className="py-1 pr-2 font-medium">{pc.packaging_material_name || "-"}</td>
                          <td className="py-1 pr-2 text-muted-foreground">{roleLabels[pc.role] || pc.role}</td>
                          <td className="py-1 text-right">{Number(pc.quantity).toLocaleString("fr-DZ")}</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              )}
            </div>
          )}
        </DialogContent>
      </Dialog>
    </div>
  )
}

export { ProductionRuns }
