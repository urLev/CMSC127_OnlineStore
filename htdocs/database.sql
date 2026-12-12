SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `CartItems`;
DROP TABLE IF EXISTS `Cart`;
DROP TABLE IF EXISTS `Shipment`;
DROP TABLE IF EXISTS `Payment`;
DROP TABLE IF EXISTS `OrderItems`;
DROP TABLE IF EXISTS `Order`;
DROP TABLE IF EXISTS `Product`;
DROP TABLE IF EXISTS `Category`;
DROP TABLE IF EXISTS `Supplier`;
DROP TABLE IF EXISTS `Employee`;
DROP TABLE IF EXISTS `User`;
DROP TABLE IF EXISTS `Address`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `Address` (
    AddressID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT DEFAULT NULL,
    Country VARCHAR(255) DEFAULT NULL,
    Address VARCHAR(255) DEFAULT NULL,
    City VARCHAR(255) DEFAULT NULL,
    Zipcode VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE `User` (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    FirstName VARCHAR(255) NOT NULL,
    LastName VARCHAR(255) NOT NULL,
    Email VARCHAR(255) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    AddressID INT DEFAULT NULL,
    ContactNumber VARCHAR(255) DEFAULT NULL,
    Role VARCHAR(255) NOT NULL DEFAULT 'Customer',
    DateCreated DATE NOT NULL DEFAULT CURRENT_DATE,
    CONSTRAINT FK_User_Address FOREIGN KEY (AddressID) REFERENCES `Address`(AddressID) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Supplier` (
    SupplierID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    CompanyName VARCHAR(255) NOT NULL,
    ContactPerson VARCHAR(255) DEFAULT NULL,
    PhoneNumber VARCHAR(255) DEFAULT NULL,
    Email VARCHAR(255) DEFAULT NULL,
    CONSTRAINT FK_Supplier_User FOREIGN KEY (UserID) REFERENCES `User`(UserID) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Employee` (
    EmployeeID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    Position VARCHAR(255) DEFAULT NULL,
    HireDate DATE DEFAULT NULL,
    CONSTRAINT FK_Employee_User FOREIGN KEY (UserID) REFERENCES `User`(UserID) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Category` (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(255) NOT NULL,
    Description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE `Product` (
    ProductID INT AUTO_INCREMENT PRIMARY KEY,
    ProductName VARCHAR(255) NOT NULL,
    Description TEXT DEFAULT NULL,
    Price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    NumberStocks INT NOT NULL DEFAULT 0,
    CategoryID INT DEFAULT NULL,
    SupplierID INT DEFAULT NULL,
    DateAdded DATE NOT NULL DEFAULT CURRENT_DATE,
    ProductStatus VARCHAR(255) NOT NULL DEFAULT 'Active',
    CONSTRAINT FK_Product_Category FOREIGN KEY (CategoryID) REFERENCES `Category`(CategoryID) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT FK_Product_Supplier FOREIGN KEY (SupplierID) REFERENCES `Supplier`(SupplierID) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Order` (
    OrderID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    OrderDate DATE NOT NULL DEFAULT CURRENT_DATE,
    TotalAmount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    OrderStatus VARCHAR(255) NOT NULL DEFAULT 'Pending',
    AddressID INT DEFAULT NULL,
    Remarks VARCHAR(255) DEFAULT NULL,
    CONSTRAINT FK_Order_User FOREIGN KEY (UserID) REFERENCES `User`(UserID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT FK_Order_Address FOREIGN KEY (AddressID) REFERENCES `Address`(AddressID) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `OrderItems` (
    OrderItemID INT AUTO_INCREMENT PRIMARY KEY,
    OrderID INT NOT NULL,
    ProductID INT NOT NULL,
    Quantity INT NOT NULL DEFAULT 1,
    UnitPrice DECIMAL(10,2) NOT NULL,
    TotalAmount DECIMAL(10,2) NOT NULL,
    CONSTRAINT FK_OrderItem_Order FOREIGN KEY (OrderID) REFERENCES `Order`(OrderID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT FK_OrderItem_Product FOREIGN KEY (ProductID) REFERENCES `Product`(ProductID) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT CHK_OrderItem_Total CHECK (TotalAmount = UnitPrice * Quantity)
) ENGINE=InnoDB;

CREATE TABLE `Payment` (
    PaymentID INT AUTO_INCREMENT PRIMARY KEY,
    OrderID INT NOT NULL,
    PaymentDate DATE NOT NULL DEFAULT CURRENT_DATE,
    PaymentMethod VARCHAR(255) NOT NULL,
    Amount DECIMAL(10,2) NOT NULL,
    PaymentStatus VARCHAR(255) NOT NULL DEFAULT 'Pending',
    CONSTRAINT FK_Payment_Order FOREIGN KEY (OrderID) REFERENCES `Order`(OrderID) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Shipment` (
    ShipmentID INT AUTO_INCREMENT PRIMARY KEY,
    ShipmentDate DATE DEFAULT NULL,
    AddressID INT DEFAULT NULL,
    OrderID INT NOT NULL,
    TrackingNumber VARCHAR(255) DEFAULT NULL,
    EstDeliveryDate DATE DEFAULT NULL,
    DeliveryDate DATE DEFAULT NULL,
    CONSTRAINT FK_Shipment_Order FOREIGN KEY (OrderID) REFERENCES `Order`(OrderID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT FK_Shipment_Address FOREIGN KEY (AddressID) REFERENCES `Address`(AddressID) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Cart` (
    CartID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    CartStatus VARCHAR(255) NOT NULL DEFAULT 'Active',
    CONSTRAINT FK_Cart_User FOREIGN KEY (UserID) REFERENCES `User`(UserID) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `CartItems` (
    CartItemID INT AUTO_INCREMENT PRIMARY KEY,
    CartID INT NOT NULL,
    ProductID INT NOT NULL,
    Quantity INT NOT NULL DEFAULT 1,
    DateMade DATE NOT NULL DEFAULT CURRENT_DATE,
    CONSTRAINT FK_CartItem_Cart FOREIGN KEY (CartID) REFERENCES `Cart`(CartID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT FK_CartItem_Product FOREIGN KEY (ProductID) REFERENCES `Product`(ProductID) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO `Address` (AddressID, UserID, Country, City, Address, Zipcode) VALUES
(34, 42, 'Guinea', 'Conakry', '89', '1'),
(439, 58, 'Syria', 'Damascus', '55', '100'),
(345, 72, 'Singapore', 'Singapore', '890', '18956'),
(824, 12, 'Kyrgyzstan', 'Bishkek', '276', '720000'),
(940, 78, 'Cambodia', 'Phnom Penh', '212', '120000'),
(429, 4, 'Sweden', 'Stockholm', '386', '111 22'),
(918, 49, 'Bangladesh', 'Dhaka', '457', '1100'),
(993, 31, 'Papua New Guinea', 'Port Moresby', '676', '121'),
(173, 53, 'Spain', 'Madrid', '754', '28001'),
(891, 77, 'Japan', 'Tokyo', '343', '150-0002'),
(666, 20, 'Canada', 'Ontario', '441', 'K1A 0A1'),
(954, 60, 'Brazil', 'Brasília', '396', '70100-000'),
(60, 83, 'Indonesia', 'Jakarta', '497', '10110');

INSERT INTO `User` (UserID, FirstName, LastName, Email, Password, AddressID, ContactNumber, Role, DateCreated) VALUES
(42, 'Patricio', 'Andrade', 'patricio@gmail.com', '12345', 34, '0999-769-8357', 'Customer', '2026-03-03'),
(58, 'Julio', 'Griego', 'julio@gmail.com', '12345', 439, '0927-021-8988', 'Customer', '2026-07-14'),
(72, 'Ernesto', 'Arellano', 'ernesto@gmail.com', '12345', 345, '0957-173-5928', 'Customer', '2026-11-09'),
(12, 'Magdalena', 'Delos Reyes', 'magdalena@gmail.com', '12345', 824, '0928-475-9371', 'Employee', '2026-08-01'),
(78, 'Bogart', 'Lopez', 'bogart@gmail.com', '12345', 940, '0925-243-3052', 'Customer', '2026-10-18'),
(4, 'Pilar', 'Orta', 'pilar@gmail.com', '12345', 429, '0994-337-9286', 'Supplier', '2026-08-20'),
(49, 'Jose', 'Aguayo', 'jose@gmail.com', '12345', 918, '0952-133-7313', 'Employee', '2026-04-08'),
(31, 'Benito', 'Salgado', 'benito@gmail.com', '12345', 993, '0983-925-5588', 'Customer', '2026-05-22'),
(53, 'Lorenzo', 'Navarro', 'lorenzo@gmail.com', '12345', 173, '0909-250-9209', 'Customer', '2026-02-09'),
(77, 'Rosa', 'Cabrera', 'rosa@gmail.com', '12345', 891, '0939-136-2320', 'Employee', '2026-04-02'),
(20, 'Jose', 'Villararon', 'josev@gmail.com', '12345', 666, '0924-433-7679', 'Employee', '2026-03-20'),
(60, 'Nate', 'Cruz', 'nate@gmail.com', '12345', 954, '0994-607-1919', 'Customer', '2026-02-12'),
(51, 'Ken', 'Sales', 'ken@gmail.com', '12345', 60, '0000-000-0000', 'Supplier', '2026-01-01'),
(83, 'Vivian', 'Wong', 'vivian@gmail.com', '12345', 60, '0000-000-0000', 'Supplier', '2026-01-01');

INSERT INTO `Supplier` (SupplierID, UserID, CompanyName, ContactPerson, PhoneNumber, Email) VALUES
(56, 51, 'Yost, Skiles and Cassin', 'Sales', '0991 705 5558', 'KenSales@cuvox.de'),
(27, 4, 'Dietrich Group', 'Tupas', '(02) 8370 0568', 'JeremiahTupas@gustr.com'),
(38, 49, 'Marquardt, Senger and Bauch', 'Zialcita', '0929 204 6611', 'PeterZialcita@teleworm.us'),
(49, 12, 'Nolan-Hilpert', 'Relosa', '0928 011 5547', 'HarryRelosa@gustr.com'),
(13, 77, 'Jacobi, Reichel and Kozey', 'Salazar', '(032) 298 8051', 'GwendolynSalazar@jourrapide.com'),
(5, 20, 'Deckow Inc', 'Alcantara', '0907 569 5497', 'LeandroAlcantara@fleckens.hu'),
(76, 83, 'Koepp LLC', 'Wong', '0976 572 5215', 'VivianWong@jourrapide.com');

INSERT INTO `Category` (CategoryName, Description) VALUES
('Electronics', 'Gadgets and tech'),
('Books', 'Educational and leisure'),
('Home & Kitchen', 'Appliances and tools');

INSERT INTO `Order` (OrderID, UserID, TotalAmount, OrderStatus, AddressID) VALUES
(1, 42, 2498.00, 'Delivered', 34),
(2, 58, 3499.00, 'Shipped', 439),
(3, 60, 899.00, 'Pending', 954);
