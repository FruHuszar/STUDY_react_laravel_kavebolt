import { useCoffeeContext } from "../contexts/CoffeeContext";
import { CoffeeCard } from "./CoffeeCard";

export function CoffeeList() {
  const { coffees, load, error } = useCoffeeContext();

  if (load) {
    return <p>Betöltés...</p>;
  }

  if (error) {
    return <p>{error}</p>;
  }

  return (
    <div style={{ display: "grid", gap: "12px" }}>
      {coffees.map((coffee) => (
        <CoffeeCard key={coffee.id} coffee={coffee} />
      ))}
    </div>
  );
}
