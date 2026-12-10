import { useState } from "react";
import type { CoffeeType } from "../types/CoffeeTypes";
import { useCoffeeContext } from "../contexts/CoffeeContext";

const DEFAULT_DOSE_GRAMS = 18;

interface CoffeeCardProps {
  coffee: CoffeeType;
}

export function CoffeeCard({ coffee }: CoffeeCardProps) {
  const { recordBrewLog } = useCoffeeContext();
  const [busy, setBusy] = useState(false);

  async function handleBrew() {
    setBusy(true);
    try {
      await recordBrewLog({
        coffee_id: coffee.id,
        dose_grams: DEFAULT_DOSE_GRAMS,
      });
    } finally {
      setBusy(false);
    }
  }

  return (
    <div
      style={{ border: "1px solid #ccc", padding: "12px", borderRadius: "8px" }}
    >
      <h3>{coffee.name}</h3>
      <p>Készlet: {coffee.stock_grams} g</p>
      <button
        onClick={handleBrew}
        disabled={busy || coffee.stock_grams < DEFAULT_DOSE_GRAMS}
      >
        {busy ? "Főzés..." : `Főzés (${DEFAULT_DOSE_GRAMS} g)`}
      </button>
    </div>
  );
}
