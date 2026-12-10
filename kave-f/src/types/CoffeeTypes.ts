export interface CoffeeType {
  id: number;
  name: string;
  stock_grams: number;
}

export interface BrewLogType {
  id: number;
  coffee_id: number;
  dose_grams: number;
  coffee?: {
    id: number;
    name: string;
    stock_grams: number;
  };
}

export interface InventoryAuditType {
  id: number;
  coffee_id: number;
  change_grams: number;
  balance_after_grams: number;
  created_at: string | null;
  coffee?: {
    id: number;
    name: string;
    stock_grams: number;
  };
}

export type NewBrewLogType = Omit<BrewLogType, "id" | "coffee">;
