import { useState, useEffect } from "react"
import { settingsApi, type SystemSettingsMap } from "../lib/api"
import { Card, CardContent } from "../components/ui/card"
import { Button } from "../components/ui/button"
import { Input } from "../components/ui/input"
import { Label } from "../components/ui/label"
import { Loading } from "../components/ui/loading"
import { Save } from "lucide-react"

const fieldMeta: Record<string, { label: string; suffix?: string; step?: string }> = {
  labor_cost: { label: "Main-d'œuvre / unité", suffix: "DZD", step: "0.01" },
  energy_cost: { label: "Énergie / unité", suffix: "DZD", step: "0.01" },
  transport_cost: { label: "Transport / unité", suffix: "DZD", step: "0.01" },
  other_cost: { label: "Autres frais / unité", suffix: "DZD", step: "0.01" },
  default_overhead_rate: { label: "Taux frais généraux", suffix: "%", step: "0.001" },
}

function Settings() {
  const [settings, setSettings] = useState<SystemSettingsMap | null>(null)
  const [loading, setLoading] = useState(true)
  const [saving, setSaving] = useState(false)
  const [saved, setSaved] = useState(false)

  useEffect(() => {
    settingsApi.get().then((res) => {
      setSettings(res.data.data)
      setLoading(false)
    })
  }, [])

  const handleChange = (key: string, rawValue: string) => {
    if (!settings) return
    const meta = fieldMeta[key]
    const value = key === "default_overhead_rate" ? rawValue : rawValue
    setSettings({ ...settings, [key]: { ...settings[key], value } })
  }

  const handleSave = async () => {
    if (!settings) return
    setSaving(true)
    try {
      const payload: Record<string, number> = {}
      for (const key of Object.keys(fieldMeta)) {
        if (settings[key]) {
          payload[key] = parseFloat(settings[key].value)
        }
      }
      await settingsApi.update(payload)
      setSaved(true)
      setTimeout(() => setSaved(false), 2000)
    } finally {
      setSaving(false)
    }
  }

  if (loading) return <Loading />

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold tracking-tight">Paramètres de calcul des coûts</h1>
          <p className="text-muted-foreground text-sm">
            Ces valeurs sont utilisées dans le calcul du prix de revient de chaque produit.
          </p>
        </div>
        <Button onClick={handleSave} disabled={saving}>
          <Save className="h-4 w-4 mr-2" />
          {saving ? "Enregistrement..." : saved ? "✓ Enregistré" : "Enregistrer"}
        </Button>
      </div>

      <Card>
        <CardContent className="pt-6">
          <div className="grid gap-6 sm:grid-cols-2">
            {Object.entries(fieldMeta).map(([key, meta]) => {
              const setting = settings?.[key]
              return (
                <div key={key}>
                  <Label htmlFor={key}>{meta.label}</Label>
                  <div className="relative mt-1.5">
                    <Input
                      id={key}
                      type="number"
                      step={meta.step ?? "0.01"}
                      value={setting?.value ?? ""}
                      onChange={(e) => handleChange(key, e.target.value)}
                    />
                    {meta.suffix && (
                      <span className="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-muted-foreground pointer-events-none">
                        {meta.suffix}
                      </span>
                    )}
                  </div>
                </div>
              )
            })}
          </div>
        </CardContent>
      </Card>
    </div>
  )
}

export { Settings }
