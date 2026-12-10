import { createContext, useContext, useState, useEffect } from "react";
import type { ReactNode } from "react";
import type {
  BrewLogType,
  CoffeeType,
  InventoryAuditType,
  NewBrewLogType,
} from "../types/CoffeeTypes";
import {
  createBrewLog,
  getBrewLogs,
  getCoffees,
  getInventoryAudits,
} from "../services/CoffeeService";

interface CoffeeContextType {
  coffees: CoffeeType[];
  brewLogs: BrewLogType[];
  audits: InventoryAuditType[];
  load: boolean;
  error: string | null;
  refreshAll: () => Promise<void>;
  recordBrewLog: (ujFozes: NewBrewLogType) => Promise<void>;
}

const CoffeeContext = createContext<CoffeeContextType | undefined>(undefined);

export function CoffeeProvider({ children }: { children: ReactNode }) {
  const [coffees, setCoffees] = useState<CoffeeType[]>([]);
  const [brewLogs, setBrewLogs] = useState<BrewLogType[]>([]);
  const [audits, setAudits] = useState<InventoryAuditType[]>([]);
  const [load, setLoad] = useState(true);
  const [error, setError] = useState<string | null>(null);

  async function refreshAll() {
    try {
      const [coffeeData, brewData, auditData] = await Promise.all([
        getCoffees(),
        getBrewLogs(),
        getInventoryAudits(),
      ]);

      setCoffees(coffeeData);
      setBrewLogs(brewData);
      setAudits(auditData);
      setError(null);
    } catch {
      setError("Nem sikerült betölteni a kávés adatokat");
    } finally {
      setLoad(false);
    }
  }

  useEffect(() => {
    refreshAll();
  }, []);

  async function recordBrewLog(ujFozes: NewBrewLogType) {
    await createBrewLog(ujFozes);
    await refreshAll();
  }

  return (
    <CoffeeContext.Provider
      value={{
        coffees,
        brewLogs,
        audits,
        load,
        error,
        refreshAll,
        recordBrewLog,
      }}
    >
      {children}
    </CoffeeContext.Provider>
  );
}

export function useCoffeeContext() {
  const context = useContext(CoffeeContext);

  if (context === undefined) {
    throw new Error("Csak Provideren belül használható!");
  }

  return context;
}
