document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('wrapper');
    const fullToggleBtn = document.getElementById('sidebar-toggle-full');
    const menuToggleBtn = document.getElementById('menu-toggle');

    // 1. تشغيل خاصية الـ Toggle الكاملة (للشاشات الكبيرة)
    if (fullToggleBtn) {
        fullToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            wrapper.classList.toggle('toggled-full');
            
            // لتغيير اتجاه السهم (تعديل الأيقونة)
            const icon = fullToggleBtn.querySelector('.sidebar-toggle-icon');
            if (wrapper.classList.contains('toggled-full')) {
                icon.classList.remove('fa-arrow-alt-circle-left');
                icon.classList.add('fa-arrow-alt-circle-right');
            } else {
                icon.classList.remove('fa-arrow-alt-circle-right');
                icon.classList.add('fa-arrow-alt-circle-left');
            }
        });
    }
    
    // 2. كود الـ Toggle القديم (للشاشات الصغيرة)
    if (menuToggleBtn) {
        menuToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            wrapper.classList.toggle('toggled');
            // التأكد من إزالة حالة الـ toggled-full عند تفعيل toggled
            wrapper.classList.remove('toggled-full');
            
            // لتغيير الأيقونة عند الحاجة
            if (fullToggleBtn) {
                 const icon = fullToggleBtn.querySelector('.sidebar-toggle-icon');
                 icon.classList.remove('fa-arrow-alt-circle-right');
                 icon.classList.add('fa-arrow-alt-circle-left');
            }
        });
    }

    // (هنا يتم وضع كود الـ Pagination التفاعلي أو أي أكواد JavaScript أخرى للنظام)
});