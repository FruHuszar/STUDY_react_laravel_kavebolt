import { useCoffeeContext } from "../contexts/CoffeeContext";

export function InventoryAuditList() {
  const { audits, load, error } = useCoffeeContext();

  if (load) {
    return <p>Betöltés...</p>;
  }

  if (error) {
    return <p>{error}</p>;
  }

  return (
    <div style={{ display: "grid", gap: "8px", marginTop: "24px" }}>
      <h2>Készletnapló (Audit)</h2>
      {audits.map((audit) => (
        <div
          key={audit.id}
          style={{
            border: "1px solid #ccc",
            padding: "10px",
            borderRadius: "8px",
          }}
        >
          <strong>{audit.coffee?.name ?? `Kávé #${audit.coffee_id}`}</strong>
          <p>
            Változás: {audit.change_grams} g | Új készlet:{" "}
            {audit.balance_after_grams} g
          </p>
          {audit.created_at && <small>{audit.created_at}</small>}
        </div>
      ))}
    </div>
  );
}
