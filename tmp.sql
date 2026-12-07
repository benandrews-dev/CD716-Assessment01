DELIMITER //

CREATE PROCEDURE prPurchaseHistory(IN p_custID INT)
BEGIN
    SELECT 
        rl.productID
        , SUM(rl.qty) as quantity
        , SUM(rl.lineTotal) as total
    FROM tRecLine rl 
    INNER JOIN tReceipt r 
    ON rl.receiptID = r.receiptID
    WHERE r.customerID = p_custID
    GROUP BY rl.productID
	ORDER BY rl.productID ASC;
END//




DELIMITER //

CREATE PROCEDURE prPurchaseHistory(IN p_custID INT)
BEGIN
    SELECT 
        rl.productID
        , SUM(rl.qty) as quantity
        , SUM(rl.lineTotal) as total
    FROM tRecLine rl 
    INNER JOIN tReceipt r 
    ON rl.receiptID = r.receiptID
    WHERE r.customerID = p_custID
    AND TIMESTAMPDIFF(year, r.receiptDate, CURRENT_DATE()) <= 1
    GROUP BY rl.productID
	ORDER BY rl.productID ASC;
END//

SELECT 
	c.custID
    , r.receiptDate
    , r.recTotal
FROM
	tCust c 
INNER JOIN tReceipt r
ON c.custID = r.customerID
ORDER BY c.custID ASC
;