import { useState, useEffect } from "react"
import {
  rawMaterialsApi,
  categoriesApi,
  unitsApi,
  type RawMaterial,
  type PriceHistory,
  type Category,
  type Unit,
} from "../lib/api"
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
  DialogTrigger,
} from "../components/ui/dialog"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../components/ui/select"
import {
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from "../components/ui/tabs"
import { Plus, History, Pencil, Trash2, Search } from "lucide-react"

function RawMaterials() {
  const [materials, setMaterials] = useState<RawMaterial[]>([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState("")
  const [dialogOpen, setDialogOpen] = useState(false)
  const [editItem, setEditItem] = useState<RawMaterial | null>(null)
  const [priceHistory, setPriceHistory] = useState<PriceHistory[]>([])
  const [historyOpen, setHistoryOpen] = useState(false)
  const [categories, setCategories] = useState<Category[]>([])
  const [units, setUnits] = useState<Unit[]>([])
  const [showNewUnit, setShowNewUnit] = useState(false)
  const [newUnitName, setNewUnitName] = useState("")
  const [newUnitSymbol, setNewUnitSymbol] = useState("")
  const [selectedCatIds, setSelectedCatIds] = useState<string[]>([])
  const [form, setForm] = useState({
    name: "", category: "", unit: "", unit_id: "", price_per_kg: "",
    supplier_id: "", stock_qty: "0", stock_alert_threshold: "0", notes: "",
  })

  const filtered = (materials ?? []).filter((m) =>
    m.name.toLowerCase().includes(search.toLowerCase())
  )

  const load = () => {
    setLoading(true)
    Promise.all([
      rawMaterialsApi.list(),
      categoriesApi.list(),
      unitsApi.list(),
    ]).then(([matRes, catRes, unitRes]) => {
      setMaterials(matRes.data.data)
      setCategories(catRes.data.data)
      setUnits(unitRes.data.data)
    }).finally(() => setLoading(false))
  }

  useEffect(() => { load() }, [])

  const openEdit = (m: RawMaterial) => {
    setEditItem(m)
    setForm({
      name: m.name, category: m.category, unit: m.unit, unit_id: m.unit_id ?? "",
      price_per_kg: m.price_per_kg, supplier_id: m.supplier_id || "",
      stock_qty: m.stock_qty?.toString() ?? "0",
      stock_alert_threshold: m.stock_alert_threshold?.toString() ?? "0",
      notes: m.notes ?? "",
    })
    setSelectedCatIds(m.categories?.map((c) => c.id) ?? [])
    setShowNewUnit(false)
    setDialogOpen(true)
  }

  const openCreate = () => {
    setEditItem(null)
    setForm({
      name: "", category: "", unit: "kg", unit_id: "", price_per_kg: "",
      supplier_id: "", stock_qty: "0", stock_alert_threshold: "0", notes: "",
    })
    setSelectedCatIds([])
    setShowNewUnit(false)
    setDialogOpen(true)
  }

  const openHistory = (m: RawMaterial) => {
    rawMaterialsApi.priceHistory(m.id).then((res) => {
      setPriceHistory(res.data.data)
    })
    setHistoryOpen(true)
  }

  const save = async () => {
    const payload: Record<string, unknown> = {
      name: form.name,
      unit: form.unit,
      price_per_kg: form.price_per_kg,
    }
    if (form.category) payload.category = form.category
    if (form.unit_id) payload.unit_id = form.unit_id
    if (form.supplier_id) payload.supplier_id = form.supplier_id
    if (form.stock_qty) payload.stock_qty = Number(form.stock_qty)
    if (form.stock_alert_threshold) payload.stock_alert_threshold = Number(form.stock_alert_threshold)
    if (form.notes) payload.notes = form.notes
    if (selectedCatIds.length > 0) payload.category_ids = selectedCatIds
    if (editItem) {
      await rawMaterialsApi.update(editItem.id, payload)
    } else {
      await rawMaterialsApi.create(payload)
    }
    setDialogOpen(false)
    load()
  }

  const remove = async (id: string) => {
    if (confirm("Supprimer cette matière première ?")) {
      await rawMaterialsApi.delete(id)
      load()
    }
  }

  if (loading) return <Loading className="h-64" />

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold">Matières premières</h1>
          <p className="text-muted-foreground">{materials.length} matières premières</p>
        </div>
        <Button onClick={openCreate}>
          <Plus className="mr-2 h-4 w-4" /> Ajouter
        </Button>
      </div>

      {/* Search */}
      <div className="relative">
        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
        <Input
          placeholder="Rechercher..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="pl-10"
        />
      </div>

      {/* Table */}
      <Card>
        <CardContent className="p-0">
          <table className="w-full">
            <thead>
              <tr className="border-b text-left text-sm font-medium text-muted-foreground">
                <th className="px-4 py-3">Nom</th>
                <th className="px-4 py-3">Catégorie</th>
                <th className="px-4 py-3">Unité</th>
                <th className="px-4 py-3">Prix/kg</th>
                <th className="px-4 py-3">Stock</th>
                <th className="px-4 py-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              {filtered.map((m) => (
                <tr key={m.id} className="border-b last:border-0 hover:bg-muted/50">
                  <td className="px-4 py-3 font-medium">{m.name}</td>
                  <td className="px-4 py-3">
                    <div className="flex flex-wrap gap-1">
                      {(m.categories?.length ? m.categories : []).map((c) => (
                        <Badge key={c.id} variant="secondary" className="text-xs">{c.name}</Badge>
                      ))}
                      {(!m.categories || m.categories.length === 0) && <span className="text-muted-foreground text-sm">-</span>}
                    </div>
                  </td>
                  <td className="px-4 py-3">{m.unit}</td>
                  <td className="px-4 py-3">{formatDZD(Number(m.price_per_kg))}</td>
                  <td className="px-4 py-3">
                    <Badge variant={Number(m.stock_qty) > 0 ? "success" : "destructive"}>
                      {Number(m.stock_qty) > 0 ? `${m.stock_qty} kg` : "Rupture"}
                    </Badge>
                  </td>
                  <td className="px-4 py-3">
                    <div className="flex gap-1">
                      <Button variant="ghost" size="icon" onClick={() => openHistory(m)} title="Historique prix">
                        <History className="h-4 w-4" />
                      </Button>
                      <Button variant="ghost" size="icon" onClick={() => openEdit(m)} title="Modifier">
                        <Pencil className="h-4 w-4" />
                      </Button>
                      <Button variant="ghost" size="icon" onClick={() => remove(m.id)} title="Supprimer">
                        <Trash2 className="h-4 w-4" />
                      </Button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </CardContent>
      </Card>

      {/* Create/Edit Dialog */}
      <Dialog open={dialogOpen} onOpenChange={setDialogOpen}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{editItem ? "Modifier" : "Ajouter"} une matière première</DialogTitle>
          </DialogHeader>
          <div className="space-y-4">
            <div>
              <Label>Nom</Label>
              <Input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} />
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
                          isOn ? selectedCatIds.filter((id) => id !== c.id) : [...selectedCatIds, c.id]
                        )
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
            <div>
              <Label>Unité</Label>
              {showNewUnit ? (
                <div className="flex gap-2">
                  <Input value={newUnitName} onChange={(e) => setNewUnitName(e.target.value)} placeholder="Nom" className="flex-1" />
                  <Input value={newUnitSymbol} onChange={(e) => setNewUnitSymbol(e.target.value)} placeholder="Symbole" className="w-20" />
                  <Button size="sm" onClick={async () => {
                    if (!newUnitName || !newUnitSymbol) return
                    const res = await unitsApi.create({ name: newUnitName, symbol: newUnitSymbol })
                    setUnits([...units, res.data.data])
                    setForm({ ...form, unit: newUnitSymbol, unit_id: res.data.data.id })
                    setShowNewUnit(false)
                    setNewUnitName(""); setNewUnitSymbol("")
                  }}>OK</Button>
                  <Button size="sm" variant="ghost" onClick={() => setShowNewUnit(false)}>X</Button>
                </div>
              ) : (
                <Select value={form.unit} onValueChange={(v) => {
                  if (v === "__new__") { setShowNewUnit(true); return }
                  const u = units.find(x => x.symbol === v)
                  setForm({ ...form, unit: v, unit_id: u?.id ?? "" })
                }}>
                  <SelectTrigger><SelectValue placeholder="Sélectionner..." /></SelectTrigger>
                  <SelectContent>
                    {units.map((u) => (
                      <SelectItem key={u.id} value={u.symbol}>{u.symbol} — {u.name}</SelectItem>
                    ))}
                    <SelectItem value="__new__" className="text-marron-500 font-medium">+ Ajouter unité</SelectItem>
                  </SelectContent>
                </Select>
              )}
            </div>
            <div>
              <Label>Prix par kg (DZD)</Label>
              <Input type="number" step="0.01" value={form.price_per_kg} onChange={(e) => setForm({ ...form, price_per_kg: e.target.value })} />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label>Stock (kg)</Label>
                <Input type="number" step="0.001" value={form.stock_qty} onChange={(e) => setForm({ ...form, stock_qty: e.target.value })} />
              </div>
              <div>
                <Label>Seuil d'alerte</Label>
                <Input type="number" step="0.001" value={form.stock_alert_threshold} onChange={(e) => setForm({ ...form, stock_alert_threshold: e.target.value })} />
              </div>
            </div>
            <div>
              <Label>Notes</Label>
              <Input value={form.notes} onChange={(e) => setForm({ ...form, notes: e.target.value })} />
            </div>
            <Button onClick={save} className="w-full">
              {editItem ? "Enregistrer" : "Créer"}
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* Price History Dialog */}
      <Dialog open={historyOpen} onOpenChange={setHistoryOpen}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>Historique des prix</DialogTitle>
          </DialogHeader>
          {priceHistory.length === 0 ? (
            <p className="text-muted-foreground text-sm">Aucun historique.</p>
          ) : (
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b text-left">
                  <th className="py-2 pr-4">Prix</th>
                  <th className="py-2 pr-4">Date</th>
                  <th className="py-2">Raison</th>
                </tr>
              </thead>
              <tbody>
                {priceHistory.map((h) => (
                  <tr key={h.id} className="border-b last:border-0">
                    <td className="py-2 pr-4">{formatDZD(Number(h.price_per_kg))}</td>
                    <td className="py-2 pr-4">{formatDate(h.changed_at)}</td>
                    <td className="py-2">{h.reason || "-"}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </DialogContent>
      </Dialog>
    </div>
  )
}

export { RawMaterials }
