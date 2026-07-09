"use strict";

/* ==========================================================
   INBILL BILLING MANAGEMENT
   billing.js
========================================================== */

/* ==========================================================
   DOM CACHE
========================================================== */

const UI={


    barcodeSearch:
        document.getElementById("barcodeSearch"),

    productSearch:
        document.getElementById("productSearch"),

    billingCart:
        document.getElementById("billingCart"),

    subtotalAmount:
        document.getElementById("subtotalAmount"),

    gstAmount:
        document.getElementById("gstAmount"),

    grandTotal:
        document.getElementById("grandTotal"),

    discount:
        document.getElementById("discount"),

    paymentMethod:
        document.getElementById("paymentMethod"),

    amountReceived:
        document.getElementById("amountReceived"),

    balanceAmount:
        document.getElementById("balanceAmount"),

    billNotes:
        document.getElementById("billNotes"),

    completeSale:
        document.getElementById("completeSale"),

    clearBill:
        document.getElementById("clearBill"),

    holdBill:
        document.getElementById("holdBill"),

    previewInvoice:
        document.getElementById("previewInvoice"),

    invoicePreviewModal:
        document.getElementById("invoicePreviewModal"),

    invoicePreviewContent:
        document.getElementById("invoicePreviewContent"),

    printInvoice:
        document.getElementById("printInvoice"),

    closeInvoice:
        document.getElementById("closeInvoice"),

    paymentSuccessModal:
        document.getElementById("paymentSuccessModal"),

    newInvoiceBtn:
        document.getElementById("newInvoiceBtn"),

    successPrintBtn:
        document.getElementById("successPrintBtn"),

    loadingOverlay:
        document.getElementById("loadingOverlay"),

    toastContainer:
        document.getElementById("toastContainer"),

    floatingCheckoutButton:
        document.getElementById("floatingCheckoutButton"),

    floatingScannerButton:
        document.getElementById("floatingScannerButton"),

    refreshBilling:
        document.getElementById("refreshBilling"),

    newBillBtn:
        document.getElementById("newBillBtn"),

    themeButton:
        document.getElementById("themeBtn"),

    notificationButton:
        document.getElementById("notificationBtn")

};

/* ==========================================================
   BILLING MODULE
========================================================== */

const Billing={

    cart:[],

    gstPercentage:18,

    discountAmount:0,

    subtotal:0,

    grandTotal:0,

    init(){

        this.bindButtons();

        this.initializeTheme();

        this.initializeNotification();

        this.initializeBarcode();

        this.initializeSearch();

        this.initializePayment();

        this.initializeKeyboard();

        this.initializeOutsideClick();

        this.renderCart();

        console.log("Billing Module Initialized");

    },

/* ==========================================================
   BUTTON EVENTS
========================================================== */

    bindButtons(){

        if(UI.clearBill){

            UI.clearBill.addEventListener("click",()=>{

                this.clearCart();

            });

        }

        if(UI.completeSale){

            UI.completeSale.addEventListener("click",()=>{

                this.completeSale();

            });

        }

        if(UI.previewInvoice){

            UI.previewInvoice.addEventListener("click",()=>{

                this.previewInvoice();

            });

        }

        if(UI.newBillBtn){

            UI.newBillBtn.addEventListener("click",()=>{

                this.clearCart();

            });

        }

        if(UI.refreshBilling){

            UI.refreshBilling.addEventListener("click",()=>{

                location.reload();

            });

        }

        if(UI.floatingCheckoutButton){

            UI.floatingCheckoutButton.addEventListener("click",()=>{

                this.completeSale();

            });

        }

    },

/* ==========================================================
   LOADER
========================================================== */

    showLoader(){

        UI.loadingOverlay.classList.add("active");

    },

    hideLoader(){

        UI.loadingOverlay.classList.remove("active");

    },

/* ==========================================================
   TOAST
========================================================== */

    toast(message,type="success"){

        const toast=document.createElement("div");

        toast.className="ib-toast";

        let color="#22C55E";

        let icon="check_circle";

        switch(type){

            case "error":

                color="#EF4444";
                icon="error";
                break;

            case "warning":

                color="#F59E0B";
                icon="warning";
                break;

            case "info":

                color="#0EA5E9";
                icon="info";
                break;

        }

        toast.style.borderLeft="6px solid "+color;

        toast.innerHTML=`

        <div style="display:flex;align-items:center;gap:12px;">

            <span class="material-icons">

                ${icon}

            </span>

            <span>

                ${message}

            </span>

        </div>

        `;

        UI.toastContainer.appendChild(toast);

        setTimeout(()=>{

            toast.remove();

        },3500);

    },

/* ==========================================================
   THEME
========================================================== */

    initializeTheme(){

        if(!UI.themeButton){

            return;

        }

        const savedTheme=localStorage.getItem("inbill-theme");

        if(savedTheme==="dark"){

            document.body.classList.add("dark-mode");

            this.updateThemeIcon(true);

        }else{

            this.updateThemeIcon(false);

        }

        UI.themeButton.addEventListener("click",()=>{

            document.body.classList.toggle("dark-mode");

            const dark=document.body.classList.contains("dark-mode");

            localStorage.setItem(

                "inbill-theme",

                dark ? "dark" : "light"

            );

            this.updateThemeIcon(dark);

        });

    },

    updateThemeIcon(isDark){

        if(!UI.themeButton){

            return;

        }

        UI.themeButton.textContent=

            isDark

            ? "light_mode"

            : "dark_mode";

    },

/* ==========================================================
   NOTIFICATION
========================================================== */

    initializeNotification(){

        if(!UI.notificationButton){

            return;

        }

        UI.notificationButton.addEventListener("click",()=>{

            this.toast(

                "No new notifications",

                "info"

            );

        });

    },

    /* ==========================================================
   BARCODE SEARCH
========================================================== */

    initializeBarcode(){

        if(!UI.barcodeSearch){

            return;

        }

        UI.barcodeSearch.addEventListener("keydown",(e)=>{

            if(e.key!=="Enter"){

                return;

            }

            e.preventDefault();

            const barcode=UI.barcodeSearch.value.trim();

            if(barcode===""){

                return;

            }

            this.addProductByBarcode(barcode);

            UI.barcodeSearch.value="";

        });

    },

/* ==========================================================
   PRODUCT SEARCH
========================================================== */

    initializeSearch(){

        if(!UI.productSearch){

            return;

        }

        UI.productSearch.addEventListener("input",()=>{

            this.filterProducts();

        });

    },

    filterProducts(){

        const keyword=UI.productSearch.value
            .trim()
            .toLowerCase();

        const rows=document.querySelectorAll(

            ".ib-product-table tbody tr"

        );

        rows.forEach(row=>{

            const text=row.innerText.toLowerCase();

            row.style.display=

                text.includes(keyword)

                ? ""

                : "none";

        });

    },

/* ==========================================================
   TABLE EVENTS
========================================================== */

    initializeTableEvents(){

        document.addEventListener("click",(e)=>{

            const addButton=e.target.closest(".ib-add-product");

            if(addButton){

                this.addProduct({

                    id:addButton.dataset.id,

                    name:addButton.dataset.name,

                    price:parseFloat(

                        addButton.dataset.price

                    ),

                    stock:parseInt(

                        addButton.dataset.stock

                    )

                });

                return;

            }

            const increase=e.target.closest(".ib-increase");

            if(increase){

                this.changeQuantity(

                    increase.dataset.id,

                    1

                );

                return;

            }

            const decrease=e.target.closest(".ib-decrease");

            if(decrease){

                this.changeQuantity(

                    decrease.dataset.id,

                    -1

                );

                return;

            }

            const remove=e.target.closest(".ib-remove-item");

            if(remove){

                this.removeItem(

                    remove.dataset.id

                );

            }

        });

    },

/* ==========================================================
   ADD PRODUCT
========================================================== */

    addProduct(product){

        const existing=this.cart.find(item=>{

            return item.id===product.id;

        });

        if(existing){

            if(existing.quantity>=existing.stock){

                this.toast(

                    "Stock limit reached",

                    "warning"

                );

                return;

            }

            existing.quantity++;

        }

        else{

            this.cart.push({

                id:product.id,

                name:product.name,

                price:product.price,

                stock:product.stock,

                quantity:1

            });

        }

        this.renderCart();

    },

/* ==========================================================
   BARCODE ADD
========================================================== */

    addProductByBarcode(barcode){

        const row=document.querySelector(

            '.ib-product-table tr td small'

        );

        const rows=document.querySelectorAll(

            ".ib-product-table tbody tr"

        );

        let found=false;

        rows.forEach(r=>{

            const code=

                r.querySelector("small")

                ?.textContent

                .trim();

            if(code===barcode){

                found=true;

                const button=

                r.querySelector(".ib-add-product");

                button.click();

            }

        });

        if(!found){

            this.toast(

                "Product not found",

                "error"

            );

        }

    },

/* ==========================================================
   CHANGE QUANTITY
========================================================== */

    changeQuantity(id,change){

        const item=this.cart.find(

            p=>p.id===id

        );

        if(!item){

            return;

        }

        item.quantity+=change;

        if(item.quantity<1){

            this.removeItem(id);

            return;

        }

        if(item.quantity>item.stock){

            item.quantity=item.stock;

            this.toast(

                "Maximum stock reached",

                "warning"

            );

        }

        this.renderCart();

    },

/* ==========================================================
   REMOVE PRODUCT
========================================================== */

    removeItem(id){

        this.cart=this.cart.filter(item=>{

            return item.id!==id;

        });

        this.renderCart();

        this.toast(

            "Item removed",

            "info"

        );

    },

/* ==========================================================
   CLEAR CART
========================================================== */

    clearCart(){

        if(this.cart.length===0){

            return;

        }

        if(!confirm(

            "Clear current bill?"

        )){

            return;

        }

        this.cart=[];

        this.renderCart();

        UI.discount.value=0;

        UI.amountReceived.value="";

        UI.balanceAmount.value="₹0.00";

        this.toast(

            "Cart cleared",

            "success"

        );

    },

/* ==========================================================
   RENDER CART
========================================================== */

    renderCart(){

        if(!UI.billingCart){

            return;

        }

        UI.billingCart.innerHTML="";

        if(this.cart.length===0){

            UI.billingCart.innerHTML=`

            <tr>

                <td colspan="5">

                    <div class="ib-empty-cart">

                        <span class="material-icons">

                            shopping_cart

                        </span>

                        <h3>

                            Cart Empty

                        </h3>

                        <p>

                            Add products to begin billing.

                        </p>

                    </div>

                </td>

            </tr>

            `;

            this.calculateTotals();

            return;

        }

        this.cart.forEach(item=>{

            UI.billingCart.innerHTML+=`

            <tr>

                <td>

                    ${item.name}

                </td>

                <td>

                    <div class="ib-qty-control">

                        <button

                        class="ib-qty-btn ib-decrease"

                        data-id="${item.id}">

                        −

                        </button>

                        <input

                        class="ib-qty-input"

                        readonly

                        value="${item.quantity}">

                        <button

                        class="ib-qty-btn ib-increase"

                        data-id="${item.id}">

                        +

                        </button>

                    </div>

                </td>

                <td>

                    ₹${item.price.toFixed(2)}

                </td>

                <td>

                    ₹${(

                        item.price*

                        item.quantity

                    ).toFixed(2)}

                </td>

                <td>

                    <button

                    class="ib-remove-item"

                    data-id="${item.id}">

                    <span class="material-icons">

                    delete

                    </span>

                    </button>

                </td>

            </tr>

            `;

        });

        this.calculateTotals();

    },

    /* ==========================================================
   CALCULATIONS
========================================================== */

    calculateTotals(){

        this.subtotal=0;

        this.cart.forEach(item=>{

            this.subtotal+=

                item.price*

                item.quantity;

        });

        const gst=

            (this.subtotal*this.gstPercentage)/100;

        this.discountAmount=

            parseFloat(

                UI.discount.value

            ) || 0;

        this.grandTotal=

            this.subtotal+

            gst-

            this.discountAmount;

        if(this.grandTotal<0){

            this.grandTotal=0;

        }

        UI.subtotalAmount.textContent=

            "₹"+

            this.subtotal.toFixed(2);

        UI.gstAmount.textContent=

            "₹"+

            gst.toFixed(2);

        UI.grandTotal.textContent=

            "₹"+

            this.grandTotal.toFixed(2);

        this.calculateBalance();

    },

/* ==========================================================
   PAYMENT
========================================================== */

    initializePayment(){

        if(UI.discount){

            UI.discount.addEventListener(

                "input",

                ()=>{

                    this.calculateTotals();

                }

            );

        }

        if(UI.amountReceived){

            UI.amountReceived.addEventListener(

                "input",

                ()=>{

                    this.calculateBalance();

                }

            );

        }

        if(UI.paymentMethod){

            UI.paymentMethod.addEventListener(

                "change",

                ()=>{

                    this.toast(

                        "Payment : "+

                        UI.paymentMethod.value,

                        "info"

                    );

                }

            );

        }

    },

    calculateBalance(){

        const received=

            parseFloat(

                UI.amountReceived.value

            ) || 0;

        const balance=

            received-

            this.grandTotal;

        UI.balanceAmount.value=

            "₹"+

            balance.toFixed(2);

    },

/* ==========================================================
   PREVIEW INVOICE
========================================================== */

    previewInvoice(){

        if(this.cart.length===0){

            this.toast(

                "Cart is empty",

                "warning"

            );

            return;

        }

        let html=`

        <div class="ib-invoice-header">

            <div class="ib-company-details">

                <h2>

                    InBill

                </h2>

                <p>

                    Smart Billing System

                </p>

            </div>

            <div class="ib-invoice-info">

                <h3>

                    Invoice

                </h3>

                <p>

                    ${invoiceNumber}

                </p>

                <p>

                    ${todayDate}

                </p>

            </div>

        </div>

        `;

        html+=`

        <table class="ib-invoice-table">

        <thead>

        <tr>

        <th>Product</th>

        <th>Qty</th>

        <th>Price</th>

        <th>Total</th>

        </tr>

        </thead>

        <tbody>

        `;

        this.cart.forEach(item=>{

            html+=`

            <tr>

            <td>

            ${item.name}

            </td>

            <td>

            ${item.quantity}

            </td>

            <td>

            ₹${item.price.toFixed(2)}

            </td>

            <td>

            ₹${(

                item.quantity*

                item.price

            ).toFixed(2)}

            </td>

            </tr>

            `;

        });

        html+=`

        </tbody>

        </table>

        `;

        html+=`

        <div class="ib-invoice-total">

            <div class="ib-summary-row">

                <span>

                    Subtotal

                </span>

                <strong>

                    ₹${this.subtotal.toFixed(2)}

                </strong>

            </div>

            <div class="ib-summary-row">

                <span>

                    GST

                </span>

                <strong>

                    ₹${(

                        this.subtotal*

                        this.gstPercentage/

                        100

                    ).toFixed(2)}

                </strong>

            </div>

            <div class="ib-summary-row">

                <span>

                    Discount

                </span>

                <strong>

                    ₹${this.discountAmount.toFixed(2)}

                </strong>

            </div>

            <div class="ib-summary-row ib-grand-total">

                <span>

                    Grand Total

                </span>

                <strong>

                    ₹${this.grandTotal.toFixed(2)}

                </strong>

            </div>

        </div>

        `;

        UI.invoicePreviewContent.innerHTML=

            html;

        UI.invoicePreviewModal.classList.add(

            "active"

        );

    },

/* ==========================================================
   PRINT
========================================================== */

    printInvoice(){

        window.print();

    },

    /* ==========================================================
   COMPLETE SALE
========================================================== */

    async completeSale(){

        if(this.cart.length===0){

            this.toast(

                "Please add at least one product.",

                "warning"

            );

            return;

        }

        const amountReceived=

            parseFloat(

                UI.amountReceived.value

            ) || 0;

        if(amountReceived<this.grandTotal){

            this.toast(

                "Insufficient payment.",

                "error"

            );

            return;

        }

        this.showLoader();


        try{

            const response=await fetch(

                "../../backend/billing/create_bill.php",

                {

                    method:"POST",

                    headers:{

                        "Content-Type":

                        "application/json"

                    },

                    body:JSON.stringify(payload)

                }

            );

            const result=

                await response.json();

            this.hideLoader();

            if(result.success){

                this.toast(

                    result.message,

                    "success"

                );

                UI.paymentSuccessModal

                .classList.add("active");

                this.loadRecentBills();

            }else{

                this.toast(

                    result.message,

                    "error"

                );

            }

        }

        catch(error){

            console.error(error);

            this.hideLoader();

            this.toast(

                "Unable to complete billing.",

                "error"

            );

        }

    },

/* ==========================================================
   RECENT BILLS
========================================================== */

    async loadRecentBills(){

        const table=document.getElementById(

            "recentBillsTable"

        );

        if(!table){

            return;

        }

        try{

            const response=await fetch(

                "../../backend/billing/recent_bills.php"

            );

            const result=

                await response.json();

            if(!result.success){

                return;

            }

            table.innerHTML="";

            result.data.forEach(bill=>{

                table.innerHTML+=`

                <tr>

                    <td>

                        ${bill.invoice_number}

                    </td>

                    <td>

                        ${bill.customer_name}

                    </td>

                    <td>

                        ${bill.total_items}

                    </td>

                    <td>

                        ₹${Number(

                            bill.total_amount

                        ).toFixed(2)}

                    </td>

                    <td>

                        ${bill.payment_method}

                    </td>

                    <td>

                        <span class="ib-status success">

                            Paid

                        </span>

                    </td>

                    <td>

                        <button

                        class="ib-table-btn ib-view-bill"

                        data-id="${bill.bill_id}">

                            <span class="material-icons">

                                visibility

                            </span>

                        </button>

                    </td>

                </tr>

                `;

            });

        }

        catch(error){

            console.error(error);

        }

    },

/* ==========================================================
   KEYBOARD SHORTCUTS
========================================================== */

    initializeKeyboard(){

        document.addEventListener(

            "keydown",

            (e)=>{

                if(e.key==="Escape"){

                    UI.invoicePreviewModal

                    ?.classList.remove("active");

                    UI.paymentSuccessModal

                    ?.classList.remove("active");

                }

                if(e.key==="F2"){

                    e.preventDefault();

                    this.clearCart();

                }

                if(e.key==="F4"){

                    e.preventDefault();

                    this.completeSale();

                }

                if(e.ctrlKey && e.key==="f"){

                    e.preventDefault();

                    UI.productSearch.focus();

                }

                if(e.ctrlKey && e.key==="b"){

                    e.preventDefault();

                    UI.barcodeSearch.focus();

                }

            }

        );

    },

/* ==========================================================
   OUTSIDE CLICK
========================================================== */

    initializeOutsideClick(){

        window.addEventListener(

            "click",

            (e)=>{

                if(

                    e.target===

                    UI.invoicePreviewModal

                ){

                    UI.invoicePreviewModal

                    .classList.remove("active");

                }

                if(

                    e.target===

                    UI.paymentSuccessModal

                ){

                    UI.paymentSuccessModal

                    .classList.remove("active");

                }

            }

        );

    }

};

/* ==========================================================
   START APPLICATION
========================================================== */

document.addEventListener(

    "DOMContentLoaded",

    ()=>{

        Billing.init();

        Billing.initializeTableEvents();

        Billing.loadRecentBills();

        if(UI.printInvoice){

            UI.printInvoice.addEventListener(

                "click",

                ()=>{

                    Billing.printInvoice();

                }

            );

        }

        if(UI.closeInvoice){

            UI.closeInvoice.addEventListener(

                "click",

                ()=>{

                    UI.invoicePreviewModal

                    .classList.remove("active");

                }

            );

        }

        if(UI.newInvoiceBtn){

            UI.newInvoiceBtn.addEventListener(

                "click",

                ()=>{

                    UI.paymentSuccessModal

                    .classList.remove("active");

                    Billing.clearCart();

                }

            );

        }

        if(UI.successPrintBtn){

            UI.successPrintBtn.addEventListener(

                "click",

                ()=>{

                    Billing.printInvoice();

                }

            );

        }

        console.log(

            "======================================"

        );

        console.log(

            " InBill Billing Module Loaded "

        );

        console.log(

            "======================================"

        );

    }

);

/* ==========================================================
   END OF FILE
========================================================== */