export const moneyFormat = (amount) => {
    return (
        "Rp. " +
        parseFloat(amount)
            .toFixed(0)
            .replace(/\B(?=(\d{3})+(?!\d))/g, ".")
    );
};
