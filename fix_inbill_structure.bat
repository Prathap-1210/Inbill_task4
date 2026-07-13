@echo off
title InBill Project Structure Fixer
color 0A

echo ============================================
echo        InBill Structure Alignment
echo ============================================
echo.

:: ==========================================================
:: MANAGER
:: ==========================================================

if not exist "manager\includes" mkdir "manager\includes"

if not exist "manager\includes\header.php" type nul > "manager\includes\header.php"
if not exist "manager\includes\navbar.php" type nul > "manager\includes\navbar.php"
if not exist "manager\includes\sidebar.php" type nul > "manager\includes\sidebar.php"
if not exist "manager\includes\footer.php" type nul > "manager\includes\footer.php"

:: ==========================================================
:: CASHIER
:: ==========================================================

if not exist "cashier\includes" mkdir "cashier\includes"

if not exist "cashier\includes\header.php" type nul > "cashier\includes\header.php"
if not exist "cashier\includes\navbar.php" type nul > "cashier\includes\navbar.php"
if not exist "cashier\includes\sidebar.php" type nul > "cashier\includes\sidebar.php"
if not exist "cashier\includes\footer.php" type nul > "cashier\includes\footer.php"

:: Bills folder (Recommended)

if not exist "cashier\bills" mkdir "cashier\bills"

if not exist "cashier\bills\index.php" type nul > "cashier\bills\index.php"
if not exist "cashier\bills\bills.css" type nul > "cashier\bills\bills.css"
if not exist "cashier\bills\bills.js" type nul > "cashier\bills\bills.js"

:: ==========================================================
:: BACKEND CASHIER
:: ==========================================================

if not exist "backend\cashier" mkdir "backend\cashier"

if not exist "backend\cashier\today_sales.php" type nul > "backend\cashier\today_sales.php"
if not exist "backend\cashier\recent_bills.php" type nul > "backend\cashier\recent_bills.php"
if not exist "backend\cashier\change_password.php" type nul > "backend\cashier\change_password.php"

:: ==========================================================
:: REPORTS
:: ==========================================================

if not exist "backend\reports" mkdir "backend\reports"

if not exist "backend\reports\sales_report.php" type nul > "backend\reports\sales_report.php"
if not exist "backend\reports\inventory_report.php" type nul > "backend\reports\inventory_report.php"
if not exist "backend\reports\employee_report.php" type nul > "backend\reports\employee_report.php"
if not exist "backend\reports\attendance_report.php" type nul > "backend\reports\attendance_report.php"
if not exist "backend\reports\dashboard_summary.php" type nul > "backend\reports\dashboard_summary.php"

:: ==========================================================
:: ASSETS
:: ==========================================================

if not exist "assets\uploads\employees" mkdir "assets\uploads\employees"
if not exist "assets\uploads\products" mkdir "assets\uploads\products"
if not exist "assets\uploads\categories" mkdir "assets\uploads\categories"

echo.
echo ============================================
echo     Structure verification completed.
echo ============================================
echo.
pause