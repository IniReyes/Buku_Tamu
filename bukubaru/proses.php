<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);
    
    if (empty($nama) || empty($email) || empty($pesan)) {
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error - Data Tidak Lengkap</title>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                
                body {
                    font-family: 'Inter', -apple-system, sans-serif;
                    background: #0a0e27;
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 20px;
                    position: relative;
                    overflow: hidden;
                }
                
                body::before {
                    content: '';
                    position: absolute;
                    top: 0; left: 0; right: 0; bottom: 0;
                    background: radial-gradient(circle at 20% 50%, rgba(231, 76, 60, 0.15) 0%, transparent 50%);
                    animation: pulse 4s ease-in-out infinite;
                }
                
                @keyframes pulse {
                    0%, 100% { opacity: 1; }
                    50% { opacity: 0.5; }
                }
                
                .container {
                    background: rgba(255, 255, 255, 0.03);
                    backdrop-filter: blur(20px);
                    border-radius: 30px;
                    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
                    max-width: 600px;
                    width: 100%;
                    padding: 60px;
                    text-align: center;
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    position: relative;
                    z-index: 1;
                    animation: slideIn 0.6s ease;
                }
                
                @keyframes slideIn {
                    from { opacity: 0; transform: translateY(30px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                
                .error-icon-wrapper {
                    width: 120px;
                    height: 120px;
                    margin: 0 auto 30px;
                    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 10px 40px rgba(255, 107, 107, 0.4);
                    animation: shake 0.5s ease;
                }
                
                .error-icon {
                    font-size: 60px;
                    color: white;
                }
                
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-10px) rotate(-5deg); }
                    75% { transform: translateX(10px) rotate(5deg); }
                }
                
                h1 {
                    color: #ff6b6b;
                    margin-bottom: 20px;
                    font-size: 32px;
                    font-weight: 800;
                }
                
                p {
                    color: rgba(255, 255, 255, 0.8);
                    margin-bottom: 40px;
                    line-height: 1.8;
                    font-size: 17px;
                }
                
                .btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 10px;
                    padding: 16px 40px;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    text-decoration: none;
                    border-radius: 15px;
                    font-weight: 600;
                    transition: all 0.3s ease;
                    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
                    font-size: 16px;
                }
                
                .btn:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='error-icon-wrapper'>
                    <i class='fas fa-times error-icon'></i>
                </div>
                <h1>Data Tidak Lengkap</h1>
                <p>Semua field harus diisi dengan lengkap. Pastikan nama, email, dan pesan telah terisi.</p>
                <a href='index.php' class='btn'>
                    <i class='fas fa-arrow-left'></i> Kembali ke Form
                </a>
            </div>
        </body>
        </html>";
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error - Format Email</title>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                
                body {
                    font-family: 'Inter', -apple-system, sans-serif;
                    background: #0a0e27;
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 20px;
                    position: relative;
                    overflow: hidden;
                }
                
                body::before {
                    content: '';
                    position: absolute;
                    top: 0; left: 0; right: 0; bottom: 0;
                    background: radial-gradient(circle at 80% 20%, rgba(241, 196, 15, 0.15) 0%, transparent 50%);
                }
                
                .container {
                    background: rgba(255, 255, 255, 0.03);
                    backdrop-filter: blur(20px);
                    border-radius: 30px;
                    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
                    max-width: 600px;
                    width: 100%;
                    padding: 60px;
                    text-align: center;
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    position: relative;
                    z-index: 1;
                    animation: slideIn 0.6s ease;
                }
                
                @keyframes slideIn {
                    from { opacity: 0; transform: translateY(30px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                
                .error-icon-wrapper {
                    width: 120px;
                    height: 120px;
                    margin: 0 auto 30px;
                    background: linear-gradient(135deg, #f39c12, #f1c40f);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 10px 40px rgba(243, 156, 18, 0.4);
                }
                
                .error-icon {
                    font-size: 60px;
                    color: white;
                }
                
                h1 {
                    color: #f39c12;
                    margin-bottom: 20px;
                    font-size: 32px;
                    font-weight: 800;
                }
                
                p {
                    color: rgba(255, 255, 255, 0.8);
                    margin-bottom: 40px;
                    line-height: 1.8;
                    font-size: 17px;
                }
                
                .btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 10px;
                    padding: 16px 40px;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    text-decoration: none;
                    border-radius: 15px;
                    font-weight: 600;
                    transition: all 0.3s ease;
                    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
                    font-size: 16px;
                }
                
                .btn:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='error-icon-wrapper'>
                    <i class='fas fa-exclamation-triangle error-icon'></i>
                </div>
                <h1>Format Email Tidak Valid</h1>
                <p>Alamat email yang Anda masukkan tidak sesuai format. Pastikan menggunakan format yang benar (contoh: nama@email.com)</p>
                <a href='index.php' class='btn'>
                    <i class='fas fa-arrow-left'></i> Kembali ke Form
                </a>
            </div>
        </body>
        </html>";
        exit;
    }
    
    echo "<!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Sukses - Data Diterima</title>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }

            body {
                font-family: 'Inter', -apple-system, sans-serif;
                background: #0a0e27;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
                position: relative;
                overflow: hidden;
            }
            
            body::before {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                background: radial-gradient(circle at 50% 50%, rgba(46, 204, 113, 0.15) 0%, transparent 50%);
                animation: pulse 3s ease-in-out infinite;
            }
            
            @keyframes pulse {
                0%, 100% { opacity: 1; transform: scale(1); }
                50% { opacity: 0.8; transform: scale(1.05); }
            }

            .container {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(20px);
                border-radius: 30px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
                max-width: 750px;
                width: 100%;
                padding: 60px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                position: relative;
                z-index: 1;
                animation: slideIn 0.6s ease;
            }
            
            @keyframes slideIn {
                from { opacity: 0; transform: scale(0.9); }
                to { opacity: 1; transform: scale(1); }
            }

            .success-icon-wrapper {
                width: 130px;
                height: 130px;
                margin: 0 auto 30px;
                background: linear-gradient(135deg, #2ecc71, #27ae60);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 15px 50px rgba(46, 204, 113, 0.5);
                animation: successPop 0.6s ease;
            }
            
            @keyframes successPop {
                0% { transform: scale(0); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
            
            .success-icon {
                font-size: 70px;
                color: white;
            }

            h1 {
                color: #2ecc71;
                text-align: center;
                margin-bottom: 15px;
                font-size: 36px;
                font-weight: 800;
            }

            .subtitle {
                text-align: center;
                color: rgba(255, 255, 255, 0.7);
                margin-bottom: 40px;
                font-size: 17px;
            }

            .data-box {
                background: rgba(255, 255, 255, 0.03);
                border-radius: 20px;
                padding: 35px;
                margin-bottom: 30px;
                border: 1px solid rgba(255, 255, 255, 0.05);
            }

            .data-item {
                display: flex;
                align-items: start;
                margin-bottom: 25px;
                padding-bottom: 25px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .data-item:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }
            
            .data-icon {
                width: 50px;
                height: 50px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 20px;
                flex-shrink: 0;
            }
            
            .data-icon i {
                font-size: 20px;
                color: white;
            }
            
            .data-content {
                flex: 1;
            }

            .data-label {
                font-weight: 600;
                color: #667eea;
                margin-bottom: 8px;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 1.5px;
            }

            .data-value {
                color: rgba(255, 255, 255, 0.95);
                font-size: 18px;
                word-wrap: break-word;
                line-height: 1.6;
            }

            .btn {
                width: 100%;
                padding: 18px;
                text-align: center;
                text-decoration: none;
                border-radius: 15px;
                font-weight: 600;
                transition: all 0.3s ease;
                font-size: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
                margin-top: 20px;
            }

            .btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
            }

            .footer-note {
                text-align: center;
                color: rgba(255, 255, 255, 0.5);
                font-size: 14px;
                margin-top: 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }
            
            @media (max-width: 768px) {
                .container { padding: 40px 30px; }
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='success-icon-wrapper'>
                <i class='fas fa-check success-icon'></i>
            </div>
            <h1>Data Berhasil Diterima!</h1>
            <p class='subtitle'>Terima kasih telah mengisi buku tamu kami</p>
            
            <div class='data-box'>
                <div class='data-item'>
                    <div class='data-icon'>
                        <i class='fas fa-user'></i>
                    </div>
                    <div class='data-content'>
                        <div class='data-label'>Nama Lengkap</div>
                        <div class='data-value'>$nama</div>
                    </div>
                </div>
                
                <div class='data-item'>
                    <div class='data-icon'>
                        <i class='fas fa-envelope'></i>
                    </div>
                    <div class='data-content'>
                        <div class='data-label'>Alamat Email</div>
                        <div class='data-value'>$email</div>
                    </div>
                </div>
                
                <div class='data-item'>
                    <div class='data-icon'>
                        <i class='fas fa-comment-dots'></i>
                    </div>
                    <div class='data-content'>
                        <div class='data-label'>Pesan Anda</div>
                        <div class='data-value'>$pesan</div>
                    </div>
                </div>
            </div>
            
            <a href='index.php' class='btn'>
                <i class='fas fa-arrow-left'></i> Kembali ke Form
            </a>
            
            <p class='footer-note'>
                <i class='fas fa-info-circle'></i>
                Data telah berhasil diterima melalui metode POST
            </p>
        </div>
    </body>
    </html>";
    
} else {
    echo "<!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Akses Ditolak</title>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            
            body {
                font-family: 'Inter', -apple-system, sans-serif;
                background: #0a0e27;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
                position: relative;
                overflow: hidden;
            }
            
            body::before {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                background: radial-gradient(circle at 80% 20%, rgba(192, 57, 43, 0.15) 0%, transparent 50%);
            }
            
            .container {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(20px);
                border-radius: 30px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
                max-width: 600px;
                width: 100%;
                padding: 60px;
                text-align: center;
                border: 1px solid rgba(255, 255, 255, 0.08);
                position: relative;
                z-index: 1;
            }
            
            .error-icon-wrapper {
                width: 120px;
                height: 120px;
                margin: 0 auto 30px;
                background: linear-gradient(135deg, #c0392b, #8e44ad);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 10px 40px rgba(192, 57, 43, 0.4);
            }
            
            .error-icon {
                font-size: 60px;
                color: white;
            }
            
            h1 {
                color: #c0392b;
                margin-bottom: 20px;
                font-size: 32px;
                font-weight: 800;
            }
            
            p {
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 40px;
                line-height: 1.8;
                font-size: 17px;
            }
            
            .btn {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 16px 40px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-decoration: none;
                border-radius: 15px;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
                font-size: 16px;
            }
            
            .btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='error-icon-wrapper'>
                <i class='fas fa-ban error-icon'></i>
            </div>
            <h1>Akses Ditolak</h1>
            <p>Halaman ini hanya dapat diakses melalui form submission.</p>
            <a href='index.php' class='btn'>
                <i class='fas fa-arrow-left'></i> Kembali ke Form
            </a>
        </div>
    </body>
    </html>";
}
?>