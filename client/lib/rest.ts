export function getTrueNumbers(obj: { [key: string]: boolean }): number[] {
  return Object.entries(obj)
    .filter(([key, value]) => value === true)
    .map(([key]) => Number(key));
}