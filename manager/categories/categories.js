/* ==========================================================
   INBILL CATEGORY MANAGEMENT
   categories.js
========================================================== */

"use strict";

/* ==========================================================
   DOM CACHE
========================================================== */

const UI = {

    categoryModal: document.getElementById("categoryModal"),

    deleteModal: document.getElementById("deleteModal"),

    imagePreviewModal: document.getElementById("imagePreviewModal"),

    categoryForm: document.getElementById("categoryForm"),

    previewImage: document.getElementById("previewImage"),

    previewLargeImage: document.getElementById("previewLargeImage"),

    loadingOverlay: document.getElementById("loadingOverlay"),

    toastContainer: document.getElementById("toastContainer"),

    addButton: document.getElementById("addCategoryBtn"),

    floatingButton: document.getElementById("floatingAddButton"),

    refreshButton: document.getElementById("refreshTable"),

    exportButton: document.getElementById("exportCategories"),

    resetButton: document.getElementById("resetFilters"),

    searchInput: document.getElementById("categorySearch"),

    statusFilter: document.getElementById("statusFilter"),

    sortFilter: document.getElementById("sortFilter"),

    imageInput: document.getElementById("categoryImage"),

    themeButton: document.getElementById("themeBtn"),

    notificationButton: document.getElementById("notificationBtn"),

    modalTitle: document.getElementById("modalTitle"),

    categoryId: document.getElementById("categoryId"),

    cancelCategory: document.getElementById("cancelCategory"),

    cancelDelete: document.getElementById("cancelDelete"),

    confirmDelete: document.getElementById("confirmDelete"),

    deleteCategoryId: document.getElementById("deleteCategoryId"),

    closePreview: document.getElementById("closeImagePreview")

};

/* ==========================================================
   CATEGORY MODULE
========================================================== */

const Category = {

    init(){

        this.bindButtons();

        this.initializeTheme();

        this.initializeNotification();

        this.initializeSearch();

        this.initializeFilters();

        this.initializeImageUpload();

        this.initializeImageViewer();

        this.initializeForm();

        this.initializeDelete();

        this.initializeExport();

        this.initializeTableEvents();

        this.initializeKeyboard();

        this.initializeOutsideClick();

        console.log("Category Module Initialized");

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

        if(UI.cancelCategory){

            UI.cancelCategory.addEventListener("click",()=>{

                this.closeCategoryModal();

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
   CATEGORY MODAL
========================================================== */

    openAddModal(){

        UI.categoryForm.reset();

        UI.modalTitle.textContent="Add Category";

        UI.categoryId.value="";

        if(UI.previewImage){

            UI.previewImage.src="../../assets/images/default-category.png";

        }

        UI.categoryModal.classList.add("active");

    },

    closeCategoryModal(){

        UI.categoryModal.classList.remove("active");

    },

    openDeleteModal(id){

        UI.deleteCategoryId.value=id;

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

        toast.style.borderLeft=`6px solid ${color}`;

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

        const icon=UI.themeButton.querySelector(".material-icons")
                    || UI.themeButton;

        icon.textContent=isDark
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

            this.filterTable();

        });

    },

/* ==========================================================
   FILTERS
========================================================== */

    initializeFilters(){

        if(UI.statusFilter){

            UI.statusFilter.addEventListener("change",()=>{

                this.filterTable();

            });

        }

        if(UI.sortFilter){

            UI.sortFilter.addEventListener("change",()=>{

                this.sortTable();

            });

        }

    },

    resetFilters(){

        if(UI.searchInput){

            UI.searchInput.value="";

        }

        if(UI.statusFilter){

            UI.statusFilter.value="";

        }

        if(UI.sortFilter){

            UI.sortFilter.value="latest";

        }

        this.filterTable();

        this.sortTable();

    },

/* ==========================================================
   FILTER TABLE
========================================================== */

    filterTable(){

        const keyword=UI.searchInput.value
                        .trim()
                        .toLowerCase();

        const status=UI.statusFilter.value;

        const rows=document.querySelectorAll(

            ".ib-product-table tbody tr"

        );

        rows.forEach(row=>{

            if(row.querySelector(".ib-empty-state")){

                return;

            }

            const text=row.innerText.toLowerCase();

            const rowStatus=row.dataset.status || "";

            let visible=true;

            if(
                keyword!=="" &&
                !text.includes(keyword)
            ){

                visible=false;

            }

            if(
                status!=="" &&
                rowStatus!==status
            ){

                visible=false;

            }

            row.style.display=visible
                ? ""
                : "none";

        });

    },

/* ==========================================================
   SORT TABLE
========================================================== */

    sortTable(){

        /*

        Backend sorting will be implemented later.

        Placeholder added intentionally.

        */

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

            if(!file.type.startsWith("image/")){

                this.toast(

                    "Please select a valid image.",

                    "warning"

                );

                UI.imageInput.value="";

                return;

            }

            const reader=new FileReader();

            reader.onload=(event)=>{

                if(UI.previewImage){

                    UI.previewImage.src=event.target.result;

                }

            };

            reader.readAsDataURL(file);

        });

    },

/* ==========================================================
   IMAGE PREVIEW
========================================================== */

    initializeImageViewer(){

        document.addEventListener("click",(e)=>{

            const image=e.target.closest(".ib-product-image");

            if(!image){

                return;

            }

            if(UI.previewLargeImage){

                UI.previewLargeImage.src=image.src;

            }

            if(UI.imagePreviewModal){

                UI.imagePreviewModal.style.display="flex";

            }

        });

        if(UI.closePreview){

            UI.closePreview.addEventListener("click",()=>{

                UI.imagePreviewModal.style.display="none";

            });

        }

    },

    /* ==========================================================
   FORM
========================================================== */

    initializeForm(){

        if(!UI.categoryForm){
            return;
        }

        UI.categoryForm.addEventListener("submit",(e)=>{

            this.saveCategory(e);

        });

    },

    async saveCategory(e){

        e.preventDefault();

        this.showLoader();

        const formData=new FormData(UI.categoryForm);

        const url=

            UI.categoryId.value===""

            ? "../../backend/categories/add_category.php"

            : "../../backend/categories/edit_category.php";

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

            console.error(error);

            this.hideLoader();

            this.toast("Unable to save category.","error");

        }

    },

/* ==========================================================
   EDIT CATEGORY
========================================================== */

    async editCategory(id){

        this.showLoader();

        try{

            const response=await fetch(

                "../../backend/categories/get_category.php?id="+id

            );

            const result=await response.json();

            this.hideLoader();

            if(!result.success){

                this.toast(result.message,"error");

                return;

            }

            const c=result.category;

            UI.modalTitle.textContent="Edit Category";

            UI.categoryId.value=c.category_id;

            document.getElementById("categoryName").value=c.category_name;

            document.getElementById("categoryDescription").value=c.description;

            document.getElementById("categoryStatus").value=c.status;

            if(c.image){

                UI.previewImage.src=

                "../../assets/images/categories/"+c.image;

            }

            UI.categoryModal.classList.add("active");

        }catch(error){

            console.error(error);

            this.hideLoader();

            this.toast("Unable to load category.","error");

        }

    },

/* ==========================================================
   DELETE
========================================================== */

    initializeDelete(){

        if(!UI.confirmDelete){

            return;

        }

        UI.confirmDelete.addEventListener("click",()=>{

            this.deleteCategory();

        });

    },

    async deleteCategory(){

        this.showLoader();

        const formData=new FormData();

        formData.append(

            "category_id",

            UI.deleteCategoryId.value

        );

        try{

            const response=await fetch(

                "../../backend/categories/delete_category.php",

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

            console.error(error);

            this.hideLoader();

            this.toast("Delete failed.","error");

        }

    },

/* ==========================================================
   EXPORT
========================================================== */

    initializeExport(){

        if(!UI.exportButton){

            return;

        }

        UI.exportButton.addEventListener("click",()=>{

            window.print();

        });

    },

/* ==========================================================
   TABLE EVENTS
========================================================== */

/* ==========================================================
   TABLE EVENTS
========================================================== */

initializeTableEvents() {

    document.addEventListener("click", (e) => {

        /* ------------------------------
           EDIT BUTTON
        ------------------------------ */

        const editButton = e.target.closest(".ib-edit-btn");

        if (editButton) {

            e.preventDefault();

            const categoryId = editButton.dataset.id;

            if (categoryId) {

                this.editCategory(categoryId);

            }

            return;

        }

        /* ------------------------------
           DELETE BUTTON
        ------------------------------ */

        const deleteButton = e.target.closest(".ib-delete-btn");

        if (deleteButton) {

            e.preventDefault();

            const categoryId = deleteButton.dataset.id;

            if (categoryId) {

                this.openDeleteModal(categoryId);

            }

            return;

        }

    });

},

/* ==========================================================
   KEYBOARD
========================================================== */

    initializeKeyboard(){

        document.addEventListener("keydown",(e)=>{

            if(e.key==="Escape"){

                this.closeCategoryModal();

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

            if(e.target===UI.categoryModal){

                this.closeCategoryModal();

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

    Category.init();

});

/* ==========================================================
   END OF FILE
========================================================== */