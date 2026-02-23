export const toDatetimeFormat = (dateStr) => {
    const date = new Date(dateStr)

    let datePart = [
        date.getFullYear(),
        date.getMonth() + 1,
        date.getDate(),
    ].map((n, i) => n.toString().padStart(i === 2 ? 2 : 2, "0")).join("-");

    let timePart = [
        date.getHours(),
        date.getMinutes(),
        date.getSeconds()
    ].map((n, i) => n.toString().padStart(2, "0")).join(":");
    return datePart + " " + timePart;
}
