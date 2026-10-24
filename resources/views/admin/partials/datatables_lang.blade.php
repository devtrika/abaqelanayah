{{-- Localize every DataTable (the compiled admin.js only sets the "processing" icon). --}}
@if (locale() === 'ar')
    <script>
        if (window.jQuery && $.fn.dataTable) {
            $.extend(true, $.fn.dataTable.defaults, {
                language: {
                    emptyTable: 'لا توجد بيانات',
                    info: 'عرض _START_ إلى _END_ من _TOTAL_',
                    infoEmpty: 'عرض 0 إلى 0 من 0',
                    infoFiltered: '(من أصل _MAX_)',
                    lengthMenu: 'عرض _MENU_',
                    loadingRecords: 'جاري التحميل...',
                    search: 'بحث:',
                    zeroRecords: 'لا توجد نتائج مطابقة',
                    paginate: { first: 'الأولى', last: 'الأخيرة', next: 'التالي', previous: 'السابق' }
                }
            });
        }
    </script>
@endif
