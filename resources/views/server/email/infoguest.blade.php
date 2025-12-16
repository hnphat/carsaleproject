<!DOCTYPE html>
<html>
<head>
    <title>Thông báo nhận tin</title>
</head>
<body>
    <h1>Bạn nhận được thông tin khách hàng mới</h1>
    <h5>Họ tên: {{ $details['hoten'] }}</h5>
    <p>Điện thoại: {{ $details['dienthoai'] }}</p>
    <p>Quan tâm: {{ $details['quantam'] }}</p>
    <p>Nguồn: {{ $details['nguon'] }}</p>
    <p>Yêu cầu (nếu có): {{ $details['yeucau'] }}</p>
    <p>Vui lòng thực hiện chăm sóc khách hàng!</p>
</body>
</html>