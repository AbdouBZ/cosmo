import { BrowserRouter, Routes, Route } from "react-router-dom"
import { Layout } from "./components/Layout"
import { Dashboard } from "./pages/Dashboard"
import { Categories } from "./pages/Categories"
import { RawMaterials } from "./pages/RawMaterials"
import { PackagingMaterials } from "./pages/PackagingMaterials"
import { Products } from "./pages/Products"
import { ProductionRuns } from "./pages/ProductionRuns"
import { Settings } from "./pages/Settings"

function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<Layout />}>
          <Route path="/" element={<Dashboard />} />
          <Route path="/categories" element={<Categories />} />
          <Route path="/matieres-premieres" element={<RawMaterials />} />
          <Route path="/emballages" element={<PackagingMaterials />} />
          <Route path="/produits" element={<Products />} />
          <Route path="/production" element={<ProductionRuns />} />
          <Route path="/parametres" element={<Settings />} />
        </Route>
      </Routes>
    </BrowserRouter>
  )
}

export default App
