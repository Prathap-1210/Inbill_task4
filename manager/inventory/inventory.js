/* ==========================================================
   INBILL PRODUCT MANAGEMENT
   inventory.js
========================================================== */

"use strict";

/* ==========================================================
   DOM CACHE
========================================================== */

const UI = {

    productModal: document.getElementById("productModal"),
    deleteModal: document.getElementById("deleteModal"),
    imagePreviewModal: document.getElementById("imagePreviewModal"),

    productForm: document.getElementById("productForm"),

    previewImage: document.getElementById("previewImage"),
    previewLargeImage: document.getElementById("previewLargeImage"),

    loadingOverlay: document.getElementById("loadingOverlay"),
    toastContainer: document.getElementById("toastContainer"),

    addButton: document.getElementById("addProductBtn"),
    floatingButton: document.getElementById("floatingAddButton"),

    refreshButton: document.getElementById("refreshTable"),
    resetButton: document.getElementById("resetFilters"),

    searchInput: document.getElementById("productSearch"),
    categoryFilter: document.getElementById("categoryFilter"),
    statusFilter: document.getElementById("statusFilter"),

    imageInput: document.getElementById("productImage"),

    themeButton: document.getElementById("themeBtn"),
    notificationButton: document.getElementById("notificationBtn"),

    modalTitle: document.getElementById("modalTitle"),

    productId: document.getElementById("productId"),

    cancelProduct: document.getElementById("cancelProduct"),

    cancelDelete: document.getElementById("cancelDelete"),

    confirmDelete: document.getElementById("confirmDelete"),

    deleteProductId: document.getElementById("deleteProductId"),

    closePreview: document.getElementById("closeImagePreview")

};

/* ==========================================================
   APPLICATION
========================================================== */

const Inventory={

    init(){

        this.bindButtons();

        this.initializeTheme();

        this.initializeSearch();

        this.initializeFilters();

        this.initializeImageUpload();

        this.initializeImageViewer();

        this.initializeForm();

        this.initializeDelete();

        this.initializeKeyboard();

        this.initializeOutsideClick();

        console.log("Inventory Initialized");

    },

/* ==========================================================
   BUTTONS
========================================================== */

    bindButtons(){

        if(UI.addButton){

            UI.addButton.addEventListener("click",()=>{

                this.openAddModal();

            });

        }

        if(UI.floatingButton){

            UI.floatingButton.addEventListener("click",()=>{

                this.openAddModal();

            });

        }

        if(UI.cancelProduct){

            UI.cancelProduct.addEventListener("click",()=>{

                this.closeProductModal();

            });

        }

        if(UI.cancelDelete){

            UI.cancelDelete.addEventListener("click",()=>{

                this.closeDeleteModal();

            });

        }

        if(UI.refreshButton){

            UI.refreshButton.addEventListener("click",()=>{

                location.reload();

            });

        }

        if(UI.resetButton){

            UI.resetButton.addEventListener("click",()=>{

                this.resetFilters();

            });

        }

    },

/* ==========================================================
   PRODUCT MODAL
========================================================== */

    openAddModal(){

        UI.productForm.reset();

        UI.modalTitle.innerText="Add Product";

        UI.productId.value="";

        if(UI.previewImage){

            UI.previewImage.src="../../assets/images/default-product.png";

        }

        UI.productModal.classList.add("active");

    },

    closeProductModal(){

        UI.productModal.classList.remove("active");

    },

    openDeleteModal(id){

        UI.deleteProductId.value=id;

        UI.deleteModal.classList.add("active");

    },

    closeDeleteModal(){

        UI.deleteModal.classList.remove("active");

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

        if(type==="error"){

            color="#EF4444";

            icon="error";

        }

        if(type==="warning"){

            color="#F59E0B";

            icon="warning";

        }

        if(type==="info"){

            color="#0EA5E9";

            icon="info";

        }

        toast.style.borderLeft="6px solid "+color;

        toast.innerHTML=`

            <div style="display:flex;align-items:center;gap:12px;">

                <span class="material-icons">${icon}</span>

                <span>${message}</span>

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

            const isDark=document.body.classList.contains("dark-mode");

            localStorage.setItem(

                "inbill-theme",

                isDark ? "dark" : "light"

            );

            this.updateThemeIcon(isDark);

        });

    },

    updateThemeIcon(isDark){

    if(!UI.themeButton){
        return;
    }

    UI.themeButton.innerText = isDark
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

                "No new notifications.",

                "info"

            );

        });

    },

/* ==========================================================
   SEARCH
========================================================== */

    initializeSearch(){

        if(!UI.searchInput){

            return;

        }

        UI.searchInput.addEventListener("input",()=>{

            this.filterProducts();

        });

    },

/* ==========================================================
   FILTERS
========================================================== */

    initializeFilters(){

        if(UI.categoryFilter){

            UI.categoryFilter.addEventListener("change",()=>{

                this.filterProducts();

            });

        }

        if(UI.statusFilter){

            UI.statusFilter.addEventListener("change",()=>{

                this.filterProducts();

            });

        }

    },

    resetFilters(){

        if(UI.searchInput){

            UI.searchInput.value="";

        }

        if(UI.categoryFilter){

            UI.categoryFilter.value="";

        }

        if(UI.statusFilter){

            UI.statusFilter.value="";

        }

        this.filterProducts();

    },

    filterProducts(){

        const keyword=UI.searchInput.value.trim().toLowerCase();

        const category=UI.categoryFilter.value;

        const status=UI.statusFilter.value;

        const rows=document.querySelectorAll(

            ".ib-product-table tbody tr"

        );

        rows.forEach(row=>{

            const text=row.innerText.toLowerCase();

            const rowCategory=row.dataset.category || "";

            const rowStatus=row.dataset.status || "";

            let visible=true;

            if(

                keyword!=="" &&

                !text.includes(keyword)

            ){

                visible=false;

            }

            if(

                category!=="" &&

                rowCategory!==category

            ){

                visible=false;

            }

            if(

                status!=="" &&

                rowStatus!==status

            ){

                visible=false;

            }

            row.style.display=

                visible

                ? ""

                : "none";

        });

    },

/* ==========================================================
   IMAGE UPLOAD
========================================================== */

    initializeImageUpload(){

        if(!UI.imageInput){

            return;

        }

        UI.imageInput.addEventListener("change",(e)=>{

            const file=e.target.files[0];

            if(!file){

                return;

            }

            const reader=new FileReader();

            reader.onload=(event)=>{

                UI.previewImage.src=

                    event.target.result;

            };

            reader.readAsDataURL(file);

        });

    },

/* ==========================================================
   IMAGE VIEWER
========================================================== */

    initializeImageViewer(){

        document.addEventListener("click",(e)=>{

            const image=e.target.closest(

                ".ib-product-image"

            );

            if(!image){

                return;

            }

            UI.previewLargeImage.src=image.src;

            UI.imagePreviewModal.style.display="flex";

        });

        if(UI.closePreview){

            UI.closePreview.addEventListener(

                "click",

                ()=>{

                    UI.imagePreviewModal.style.display="none";

                }

            );

        }

    },
    
/* ==========================================================
   FORM SUBMISSION
========================================================== */

    initializeForm(){

        if(!UI.productForm){

            return;

        }

        UI.productForm.addEventListener(

            "submit",

            (e)=>{

                this.saveProduct(e);

            }

        );

    },

    async saveProduct(e){

        e.preventDefault();

        this.showLoader();

        const formData=new FormData(UI.productForm);

        const url=

            UI.productId.value===""

            ?

            "../../backend/inventory/add_product.php"

            :

            "../../backend/inventory/update_product.php";

        try{

            const response=await fetch(url,{

                method:"POST",

                body:formData

            });

            const result=await response.json();

            this.hideLoader();

            if(result.success){

                this.toast(result.message,"success");

                setTimeout(()=>{

                    location.reload();

                },1000);

            }else{

                this.toast(result.message,"error");

            }

        }catch(error){

            this.hideLoader();

            console.error(error);

            this.toast("Server Error","error");

        }

    },

/* ==========================================================
   EDIT PRODUCT
========================================================== */

    async editProduct(id){

        this.showLoader();

        try{

            const response=await fetch(

                "../../backend/inventory/get_product.php?id="+id

            );

            const result=await response.json();

            this.hideLoader();

            if(!result.success){

                this.toast(result.message,"error");

                return;

            }

            const p=result.product;

            UI.modalTitle.innerText="Edit Product";

            UI.productId.value=p.product_id;

            document.getElementById("productName").value=p.product_name;

            document.getElementById("category").value=p.category_id;

            document.getElementById("barcode").value=p.barcode;

            document.getElementById("buyingPrice").value=p.buying_price;

            document.getElementById("sellingPrice").value=p.selling_price;

            document.getElementById("stock").value=p.stock;

            document.getElementById("minimumStock").value=p.minimum_stock;

            if(p.image){

                UI.previewImage.src=

                "../../assets/images/products/"+p.image;

            }

            UI.productModal.classList.add("active");

        }

        catch(error){

            this.hideLoader();

            console.error(error);

            this.toast("Unable to load product.","error");

        }

    },

/* ==========================================================
   DELETE PRODUCT
========================================================== */

    initializeDelete(){

        if(!UI.confirmDelete){

            return;

        }

        UI.confirmDelete.addEventListener("click",()=>{

            this.deleteProduct();

        });

    },

    async deleteProduct(){

        this.showLoader();

        const formData=new FormData();

        formData.append(

            "product_id",

            UI.deleteProductId.value

        );

        try{

            const response=await fetch(

                "../../backend/inventory/delete_product.php",

                {

                    method:"POST",

                    body:formData

                }

            );

            const result=await response.json();

            this.hideLoader();

            this.closeDeleteModal();

            if(result.success){

                this.toast(result.message,"success");

                setTimeout(()=>{

                    location.reload();

                },1000);

            }else{

                this.toast(result.message,"error");

            }

        }catch(error){

            this.hideLoader();

            console.error(error);

            this.toast("Delete Failed","error");

        }

    },

/* ==========================================================
   EXPORT
========================================================== */

    initializeExport(){

        const exportButton=document.getElementById("exportProducts");

        if(!exportButton){

            return;

        }

        exportButton.addEventListener("click",()=>{

            window.print();

        });

    },

/* ==========================================================
   EVENT DELEGATION
========================================================== */

    initializeTableEvents(){

        document.addEventListener("click",(e)=>{

            const edit=e.target.closest(".edit-btn");

            const del=e.target.closest(".delete-btn");

            if(edit){

                this.editProduct(edit.dataset.id);

                return;

            }

            if(del){

                this.openDeleteModal(del.dataset.id);

            }

        });

    },

/* ==========================================================
   KEYBOARD
========================================================== */

    initializeKeyboard(){

        document.addEventListener("keydown",(e)=>{

            if(e.key==="Escape"){

                this.closeProductModal();

                this.closeDeleteModal();

                if(UI.imagePreviewModal){

                    UI.imagePreviewModal.style.display="none";

                }

            }

        });

    },

/* ==========================================================
   OUTSIDE CLICK
========================================================== */

    initializeOutsideClick(){

        window.addEventListener("click",(e)=>{

            if(e.target===UI.productModal){

                this.closeProductModal();

            }

            if(e.target===UI.deleteModal){

                this.closeDeleteModal();

            }

            if(e.target===UI.imagePreviewModal){

                UI.imagePreviewModal.style.display="none";

            }

        });

    }

};

/* ==========================================================
   START APPLICATION
========================================================== */

document.addEventListener("DOMContentLoaded",()=>{

    Inventory.init();

    Inventory.initializeNotification();

    Inventory.initializeExport();

    Inventory.initializeTableEvents();

});

/* ==========================================================
   END OF FILE
========================================================== */
