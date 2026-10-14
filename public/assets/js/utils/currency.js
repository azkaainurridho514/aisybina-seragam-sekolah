const formatPrice = (amount, prefix = true, decimals = 0) => {
  const number = new Intl.NumberFormat("id-ID", {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  }).format(Number(amount) || 0);

  return prefix ? `Rp ${number}` : number;
};