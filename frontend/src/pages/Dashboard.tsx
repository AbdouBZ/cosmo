import { useState, useEffect } from "react"
import { Card, CardContent, CardHeader, CardTitle } from "../components/ui/card"
import { Loading } from "../components/ui/loading"
import { rawMaterialsApi, packagingMaterialsApi, productsApi, productionRunsApi } from "../lib/api"
import { Package, FlaskConical, Box, Factory } from "lucide-react"

function Dashboard() {
  const [loading, setLoading] = useState(true)
  const [stats, setStats] = useState({ rawMaterials: 0, packaging: 0, products: 0, activeProducts: 0, productionRuns: 0 })

  useEffect(() => {
    Promise.all([
      rawMaterialsApi.list(),
      packagingMaterialsApi.list(),
      productsApi.list(),
      productionRunsApi.list(),
    ])
      .then(([rm, pkg, prod, runs]) => {
        setStats({
          rawMaterials: rm.data.data.length,
          packaging: pkg.data.data.length,
          products: prod.data.data.length,
          activeProducts: prod.data.data.filter((p) => p.is_active).length,
          productionRuns: runs.data.data.length,
        })
      })
      .finally(() => setLoading(false))
  }, [])

  if (loading) return <Loading className="h-64" />

  const cards = [
    { title: "Matières premières", value: stats.rawMaterials, icon: FlaskConical, color: "text-blue-600" },
    { title: "Emballages", value: stats.packaging, icon: Box, color: "text-amber-600" },
    { title: "Produits actifs", value: stats.activeProducts, icon: Package, color: "text-emerald-600" },
    { title: "Ordres production", value: stats.productionRuns, icon: Factory, color: "text-marron-500" },
  ]

  return (
    <div className="space-y-6">
      <div>
        <h1 className="text-2xl font-bold">Tableau de bord</h1>
        <p className="text-muted-foreground">Vue d'ensemble de votre gamme cosmétique</p>
      </div>

      <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        {cards.map((card) => {
          const Icon = card.icon
          return (
            <Card key={card.title}>
              <CardHeader className="flex flex-row items-center justify-between pb-2">
                <CardTitle className="text-sm font-medium">{card.title}</CardTitle>
                <Icon className={`h-5 w-5 ${card.color}`} />
              </CardHeader>
              <CardContent>
                <div className="text-3xl font-bold">{card.value}</div>
              </CardContent>
            </Card>
          )
        })}
      </div>
    </div>
  )
}

export { Dashboard }
