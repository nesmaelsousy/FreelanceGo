<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسالة جديدة</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .email-container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .email-header {
            background: linear-gradient(135deg, #db34caad, #4a2c50);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .email-header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .email-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 14px;
            opacity: 0.8;
        }
        
        .email-content {
            padding: 30px;
        }
        
        .email-subject {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .email-body {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
            white-space: pre-line;
        }
        
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #eee;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        
        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-reply {
            background: #3498db;
            color: white;
        }
        
        .btn-reply:hover {
            background: #2980b9;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .sender-info {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        
        .sender-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            margin-left: 15px;
        }
        
        .sender-details {
            flex: 1;
        }
        
        .sender-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .sender-email {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .priority-high {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            margin-right: 10px;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .email-container {
                border-radius: 8px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .email-meta {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>رسالة جديدة</h1>
            <div class="email-meta">
                <div>من: إدارة النظام</div>
                <div>التاريخ: ١٥ نوفمبر ٢٠٢٣</div>
            </div>
        </div>
        
        <div class="email-content">
            <div class="sender-info">
                <div class="sender-avatar">إ</div>
                <div class="sender-details">
                    <div class="sender-name">إدارة النظام</div>
                    <div class="sender-email">admin@example.com</div>
                </div>
            </div>
            
            <div class="email-subject">
                <span class="priority-high">مهم</span>
              {{ $title }}
            </div>
            
            <div class="email-body">
            {{ $text }}
            </div>
            
    
        </div>
        
        <div class="email-footer">
            هذه رسالة آلية، يرجى عدم الرد على هذا البريد الإلكتروني
        </div>
    </div>
</body>
</html>