
SELECT DISTINCT r.customerID
FROM tReceipt r
INNER JOIN tRecLine rl 
INNER JOIN (
SELECT rl.productID
	, sum(rl.qty) as 'total_quantity'
FROM tRecLine rl
GROUP BY rl.productID
ORDER BY SUM(rl.qty) DESC
LIMIT 10
) TT
ON TT.productID = rl.productID
ON r.receiptID = rl.receiptID;