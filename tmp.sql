
| ADD [CONSTRAINT [symbol]] FOREIGN KEY
        [index_name] (col_name,...)
        reference_definition


ADD CONSTRAINT name FOREIGN KEY (....) ...

ALTER TABLE tReceipt ADD CONSTRAINT fk_tReceipt_custID FOREIGN KEY (customerID) REFERENCES tCust(custID);

ALTER TABLE tRecLine ADD CONSTRAINT fk_tRecLine_receiptID FOREIGN KEY (receiptID) REFERENCES tReceipt(receiptID);

ALTER TABLE tRecLine ADD CONSTRAINT fk_tRecLine_productID FOREIGN KEY (productID) REFERENCES tProduct(productID);