export function shuffleArray<T>(inputArray: T[]): T[] {
  const array = [...inputArray];

  for (let i = array.length - 1; i > 0; i--) {
    // Generate a random index between 0 and i (inclusive)
    const j = Math.floor(Math.random() * (i + 1));

    // Swap elements at indices i and j
    [array[i], array[j]] = [array[j], array[i]];
  }
  return array;
}

export function areArraysEqualUnordered<T extends number | string | boolean>(arr1: T[], arr2: T[]): boolean {
  if (arr1.length !== arr2.length) {
    return false;
  }

  // Создаем копии и сортируем массивы
  const sortedArr1 = [...arr1].sort((a, b) => {
    if (typeof a === 'number' && typeof b === 'number') {
      return a - b;
    }
    // Для строк и boolean используем стандартное сравнение
    return a < b ? -1 : a > b ? 1 : 0;
  });

  const sortedArr2 = [...arr2].sort((a, b) => {
    if (typeof a === 'number' && typeof b === 'number') {
      return a - b;
    }
    return a < b ? -1 : a > b ? 1 : 0;
  });

  for (let i = 0; i < sortedArr1.length; i++) {
    if (sortedArr1[i] !== sortedArr2[i]) {
      return false;
    }
  }
  return true;
}