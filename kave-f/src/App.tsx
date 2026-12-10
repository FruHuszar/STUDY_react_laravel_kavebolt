import { CoffeeProvider } from "./contexts/CoffeeContext";
import { CoffeeList } from "./components/CoffeeList";
import { InventoryAuditList } from "./components/InventoryAuditList";

export function App() {
  return (
    <CoffeeProvider>
      <main
        style={{ maxWidth: "600px", margin: "24px auto", padding: "0 16px" }}
      >
        <h1>Kávékészlet</h1>
        <CoffeeList />
        <InventoryAuditList />
      </main>
    </CoffeeProvider>
  );
}

export default App;
