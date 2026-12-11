<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $details['title'] ?? 'Thông báo nhận tin' }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #222; line-height: 1.6;">
    <h2 style="color: #002c5f;">Bạn nhận được thông tin khách hàng mới</h2>
    <table cellpadding="6" cellspacing="0" border="0" style="border-collapse: collapse;">
        @if(!empty($details['yeucau']))
        <tr>
            <td><strong>Loại yêu cầu:</strong></td>
            <td>{{ $details['yeucau'] }}</td>
        </tr>
        @endif
        @if(!empty($details['hoten']))
        <tr>
            <td><strong>Họ tên:</strong></td>
            <td>{{ $details['hoten'] }}</td>
        </tr>
        @endif
        @if(!empty($details['dienthoai']))
        <tr>
            <td><strong>Điện thoại:</strong></td>
            <td>{{ $details['dienthoai'] }}</td>
        </tr>
        @endif
        @if(!empty($details['email']))
        <tr>
            <td><strong>Email:</strong></td>
            <td>{{ $details['email'] }}</td>
        </tr>
        @endif
        @if(!empty($details['quantam']))
        <tr>
            <td><strong>Dòng xe quan tâm:</strong></td>
            <td>{{ $details['quantam'] }}</td>
        </tr>
        @endif
        @if(!empty($details['noidung']))
        <tr>
            <td><strong>Nội dung chi tiết:</strong></td>
            <td>{{ $details['noidung'] }}</td>
        </tr>
        @endif
        @if(!empty($details['nguon']))
        <tr>
            <td><strong>Nguồn trang:</strong></td>
            <td>{{ $details['nguon'] }}</td>
        </tr>
        @endif
    </table>
    <p style="margin-top: 16px;">Vui lòng thực hiện chăm sóc khách hàng!</p>
</body>
</html>
