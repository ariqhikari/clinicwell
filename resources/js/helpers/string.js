export function levenshteinDistance(a, b) {
    const an = a.length;
    const bn = b.length;
    if (an === 0) return bn;
    if (bn === 0) return an;

    const matrix = Array.from(Array(bn + 1), () => Array(an + 1).fill(0));
    for (let i = 0; i <= bn; i++) matrix[i][0] = i;
    for (let j = 0; j <= an; j++) matrix[0][j] = j;

    for (let i = 1; i <= bn; i++) {
        for (let j = 1; j <= an; j++) {
            const cost = b[i - 1] === a[j - 1] ? 0 : 1;
            matrix[i][j] = Math.min(
                matrix[i - 1][j] + 1,
                matrix[i][j - 1] + 1,
                matrix[i - 1][j - 1] + cost
            );
        }
    }

    return matrix[bn][an];
  }

export function findNearestStringObject(array, key, searchString) {
    let nearestObject = null;
    let minDistance = Infinity;

    array.forEach((obj) => {
        const distance = levenshteinDistance(obj[key], searchString);
        if (distance < minDistance) {
            minDistance = distance;
            nearestObject = obj;
        }
    });

    return nearestObject;
}
