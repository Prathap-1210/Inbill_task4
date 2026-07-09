@echo off
title InBill Billing Backend Creator
color 0A

echo ============================================
echo      InBill Billing Backend Generator
echo ============================================
echo.

REM Move to project root if needed
cd /d %~dp0

REM Create backend\billing folder
if not exist "backend\billing" (
    mkdir "backend\billing"
    echo [OK] Created backend\billing
) else (
    echo [OK] backend\billing already exists
)

echo.

REM Create PHP Files
type nul > "backend\billing\create_bill.php"
type nul > "backend\billing\recent_bills.php"
type nul > "backend\billing\get_bill.php"
type nul > "backend\billing\search_product.php"
type nul > "backend\billing\search_customer.php"
type nul > "backend\billing\update_payment.php"
type nul > "backend\billing\delete_bill.php"
type nul > "backend\billing\print_bill.php"
type nul > "backend\billing\generate_invoice.php"
type nul > "backend\billing\bill_statistics.php"
type nul > "backend\billing\export_bill.php"
type nul > "backend\billing\validate_bill.php"

echo.
echo ============================================
echo   Billing Backend Files Created Successfully
echo ============================================
echo.

echo Files Created:
echo --------------------------------------------
echo create_bill.php
echo recent_bills.php
echo get_bill.php
echo search_product.php
echo search_customer.php
echo update_payment.php
echo delete_bill.php
echo print_bill.php
echo generate_invoice.php
echo bill_statistics.php
echo export_bill.php
echo validate_bill.php
echo --------------------------------------------

echo.
pause