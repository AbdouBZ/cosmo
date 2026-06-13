import { useState, useEffect } from "react"
import { packagingMaterialsApi, categoriesApi, type PackagingMaterial, type Category } from "../lib/api"
import { formatDZD, formatDate } from "../lib/utils"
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
import { Plus, Pencil, Trash2, Search } from "lucide-react"

const TYPE_LABELS: Record<string, string> = {
  bottle: "Flacon",
  cap: "Bouchon",
  box: "Boîte",
  label: "Étiquette",
  bag: "Sac",
  carton_box: "Carton",
  accessory: "Accessoire",
  other: "Autre",
}

function PackagingMaterials() {
  const [materials, setMaterials] = useState<PackagingMaterial[]>([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState("")
  const [dialogOpen, setDialogOpen] = useState(false)
  const [editItem, setEditItem] = useState<PackagingMaterial | null>(null)
  const [categories, setCategories] = useState<Category[]>([])
  const [selectedCatIds, setSelectedCatIds] = useState<string[]>([])
  const [form, setForm] = useState({ name: "", category: "", type: "bottle", unit_price: "", stock_qty: 0 })

  const filtered = materials.filter((m) =>
    m.name.toLowerCase().includes(search.toLowerCase())
  )

  const load = () => {
    setLoading(true)
    Promise.all([
      packagingMaterialsApi.list(),
      categoriesApi.list(),
    ]).then(([matRes, catRes]) => {
      setMaterials(matRes.data.data)
      setCategories(catRes.data.data)
    }).finally(() => setLoading(false))
  }

  useEffect(() => { load() }, [])

  const openEdit = (m: PackagingMaterial) => {
    setEditItem(m)
    setForm({ name: m.name, category: m.category, type: m.type, unit_price: m.unit_price, stock_qty: m.stock_qty })
    setSelectedCatIds(m.categories?.map((c) => c.id) ?? [])
    setDialogOpen(true)
  }

  const openCreate = () => {
    setEditItem(null)
    setForm({ name: "", category: "", type: "bottle", unit_price: "", stock_qty: 0 })
    setSelectedCatIds([])
    setDialogOpen(true)
  }

  const save = async () => {
    const payload: Record<string, unknown> = { name: form.name, type: form.type, unit_price: form.unit_price, stock_qty: Number(form.stock_qty) }
    if (selectedCatIds.length > 0) payload.category_ids = selectedCatIds
    if (editItem) {
      await packagingMaterialsApi.update(editItem.id, payload)
    } else {
      await packagingMaterialsApi.create(payload)
    }
    setDialogOpen(false)
    load()
  }

  const remove = async (id: string) => {
    if (confirm("Supprimer cet emballage ?")) {
      await packagingMaterialsApi.delete(id)
      load()
    }
  }

  if (loading) return <Loading className="h-64" />

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold">Emballages</h1>
          <p className="text-muted-foreground">{materials.length} emballages</p>
        </div>
        <Button onClick={openCreate}>
          <Plus className="mr-2 h-4 w-4" /> Ajouter
        </Button>
      </div>

      <div className="relative">
        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
        <Input placeholder="Rechercher..." value={search} onChange={(e) => setSearch(e.target.value)} className="pl-10" />
      </div>

      <Card>
        <CardContent className="p-0">
          <table className="w-full">
            <thead>
              <tr className="border-b text-left text-sm font-medium text-muted-foreground">
                <th className="px-4 py-3">Nom</th>
                <th className="px-4 py-3">Catégorie</th>
                <th className="px-4 py-3">PU</th>
                <th className="px-4 py-3">Stock</th>
                <th className="px-4 py-3">Statut</th>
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
                  <td className="px-4 py-3">{formatDZD(Number(m.unit_price))}</td>
                  <td className="px-4 py-3">{m.stock_qty}</td>
                  <td className="px-4 py-3">
                    <Badge variant={m.stock_qty > 0 ? "success" : "destructive"}>
                      {m.stock_qty > 0 ? `${m.stock_qty} en stock` : "Rupture"}
                    </Badge>
                  </td>
                  <td className="px-4 py-3">
                    <div className="flex gap-1">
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

      <Dialog open={dialogOpen} onOpenChange={setDialogOpen}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{editItem ? "Modifier" : "Ajouter"} un emballage</DialogTitle>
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
              <Label>Prix unitaire (DZD)</Label>
              <Input type="number" step="0.01" value={form.unit_price} onChange={(e) => setForm({ ...form, unit_price: e.target.value })} />
            </div>
            <div>
              <Label>Quantité en stock</Label>
              <Input type="number" value={form.stock_qty} onChange={(e) => setForm({ ...form, stock_qty: Number(e.target.value) })} />
            </div>
            <Button onClick={save} className="w-full">
              {editItem ? "Enregistrer" : "Créer"}
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  )
}

export { PackagingMaterials }
