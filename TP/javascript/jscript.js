document.querySelectorAll('.asider ul li a').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetSection = document.querySelector(this.getAttribute('href'));
        
        // إلغاء الحركة الحالية للقسم
        document.querySelectorAll('.section').forEach(section => section.style.transform = 'translateX(0)');

        // إضافة تأثير انسحاب للقسم المطلوب
        targetSection.style.transform = 'translateX(20px)';

        // الانتقال السلس إلى القسم
        targetSection.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        // إعادة القسم إلى موضعه بعد الانتقال
        setTimeout(() => {
            targetSection.style.transform = 'translateX(0)';
        }, 600);
    });
});
