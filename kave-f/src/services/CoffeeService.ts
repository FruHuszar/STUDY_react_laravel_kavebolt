import type {
  BrewLogType,
  CoffeeType,
  InventoryAuditType,
  NewBrewLogType,
} from "../types/CoffeeTypes";

const GRAPHQL_URL = import.meta.env.VITE_GRAPHQL_URL || "/graphql";

async function graphqlRequest<T>(
  query: string,
  variables?: Record<string, unknown>,
): Promise<T> {
  const response = await fetch(GRAPHQL_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify({ query, variables }),
  });

  if (!response.ok) {
    throw new Error("GraphQL kérés sikertelen");
  }

  const json = await response.json();

  if (json.errors && json.errors.length > 0) {
    throw new Error(json.errors[0].message || "GraphQL hiba történt");
  }

  return json.data as T;
}

export async function getCoffees(): Promise<CoffeeType[]> {
  const query = `
    query {
      coffees {
        id
        name
        stock_grams
      }
    }
  `;

  return graphqlRequest<{ coffees: CoffeeType[] }>(query).then(
    (data) => data.coffees,
  );
}

export async function getBrewLogs(): Promise<BrewLogType[]> {
  const query = `
    query {
      brewLogs {
        id
        coffee_id
        dose_grams
        coffee {
          id
          name
          stock_grams
        }
      }
    }
  `;

  return graphqlRequest<{ brewLogs: BrewLogType[] }>(query).then(
    (data) => data.brewLogs,
  );
}

export async function getInventoryAudits(): Promise<InventoryAuditType[]> {
  const query = `
    query {
      inventoryAudits {
        id
        coffee_id
        change_grams
        balance_after_grams
        created_at
        coffee {
          id
          name
          stock_grams
        }
      }
    }
  `;

  return graphqlRequest<{ inventoryAudits: InventoryAuditType[] }>(query).then(
    (data) => data.inventoryAudits,
  );
}

export async function createBrewLog(
  ujFozes: NewBrewLogType,
): Promise<BrewLogType> {
  const mutation = `
    mutation CreateBrewLog($coffee_id: ID!, $dose_grams: Float!) {
      createBrewLog(coffee_id: $coffee_id, dose_grams: $dose_grams) {
        id
        coffee_id
        dose_grams
        coffee {
          id
          name
          stock_grams
        }
      }
    }
  `;

  return graphqlRequest<{ createBrewLog: BrewLogType }>(mutation, {
    coffee_id: String(ujFozes.coffee_id),
    dose_grams: ujFozes.dose_grams,
  }).then((data) => data.createBrewLog);
}
