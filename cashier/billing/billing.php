<?php

session_start();

$userRole = strtolower(trim((string)($_SESSION['role'] ?? '')));

if (!isset($_SESSION['user_id']) || $userRole !== 'cashier') {
    header("Location: ../../authentication/login/login.html");
    exit();
}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

$relPath = '../../';
$pageTitle = 'Billing';
$pageSubtitle = 'Create and manage sales invoices';
$extraCss = ['cashier/billing/billing.css'];
$extraJs = ['cashier/billing/billing.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

    <div class="ib-billing-grid">
        <div class="ib-card ib-billing-products-card">
            <div class="ib-card-header">
                <div>
                    <h2>Products</h2>
                    <p>Search and add items to the current sale.</p>
                </div>
                <input type="search" id="productSearch" placeholder="Search products or barcode" class="ib-billing-search">
            </div>
            <div id="productList" class="ib-product-list"></div>
        </div>

        <div class="ib-card ib-billing-summary-card">
            <div class="ib-card-header">
                <div>
                    <h2>Current Bill</h2>
                    <p>Review items before completing payment.</p>
                </div>
            </div>
            <div class="ib-cart-wrapper">
                <table class="ib-cart-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody id="billingCart"></tbody>
                </table>
            </div>
            <div class="ib-billing-form">
                <label>
                    Discount
                    <input type="number" id="discount" value="0" min="0" step="0.01">
                </label>
                <label>
                    Payment Method
                    <select id="paymentMethod">
                        <option value="Cash">Cash</option>
                        <option value="Card">Card</option>
                        <option value="UPI">UPI</option>
                    </select>
                </label>
                <label>
                    Amount Received
                    <input type="number" id="amountReceived" min="0" step="0.01" placeholder="0.00">
                </label>
                <div class="ib-summary-lines">
                    <div><span>Subtotal</span><strong id="subtotalAmount">₹0.00</strong></div>
                    <div><span>Tax</span><strong id="gstAmount">₹0.00</strong></div>
                    <div><span>Balance</span><strong id="balanceAmount">₹0.00</strong></div>
                    <div class="ib-grand-total"><span>Grand Total</span><strong id="grandTotal">₹0.00</strong></div>
                </div>
                <div class="ib-billing-actions">
                    <button type="button" id="clearBill" class="ib-secondary-btn">Clear</button>
                    <button type="button" id="completeSale" class="ib-primary-btn">Complete Sale</button>
                </div>
            </div>
        </div>
    </div>

    <div id="toastContainer" class="toast-container"></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
