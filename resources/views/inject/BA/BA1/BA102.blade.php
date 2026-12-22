@section("list_before_script")
<script>
    // 客戶資料清單：預設依客戶類別代碼升冪排序（表頭顯示排序圖示，仍可點擊切換）
    window.defaultSortBy = [{ field: 'client_cat', order: 'asc' }];
</script>
@endsection
