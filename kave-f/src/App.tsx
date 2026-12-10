import { CoffeeProvider } from "./contexts/CoffeeContext";
import { CoffeeList } from "./components/CoffeeList";

export function App() {
  return (
    <CoffeeProvider>
      <main
        style={{ maxWidth: "600px", margin: "24px auto", padding: "0 16px" }}
      >
        <h1>Kávékészlet</h1>
        <CoffeeList />
      </main>
    </CoffeeProvider>
  );
}

export default App;
