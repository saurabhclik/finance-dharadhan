<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dharadhan Estates & Finance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
    .form-select {
        border: none !important;
        border-radius: 12px !important;
        padding: 14px 18px !important;
        font-size: 15px !important;
        font-weight: 500 !important;
        color: #333 !important;
        box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.05),
            inset -2px -2px 5px rgba(255, 255, 255, 0.8) !important;
        transition: all 0.3s ease !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
    }
    .hero::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:url( "{{ asset('images/e72064041601309080cb5cef4d9d9da23eb66c04.png')}}") center/cover no-repeat;
    opacity:0.15;
    top:0;
    left:0;
}

    .form-select:hover {
        background: #e9edf2 !important;
    }

    .form-select:focus {
        outline: none !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15),
            0 4px 12px rgba(0, 0, 0, 0.08) !important;
    }

    .form-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M2 5l6 6 6-6'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 18px center !important;
        background-size: 14px !important;
    }

    .custom-container {
        max-width: 1200px;
        width: 100%;
        height: 605px;
        display: flex;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .image-wrapper {
        width: 50%;
        background:url( "{{ asset('images/background.png')}}") center/cover no-repeat;
        position: relative;
        display: flex;


    }

    .image-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.7));
    }


    .input-wrapper input:focus {
        border-color: #2c2ccc;
        box-shadow: 0 0 0 0.2rem rgba(44, 44, 204, 0.15);
        outline: none;
    }



    input,
    select,
    .form-control,
    .form-select {
        border: none !important;
        border-bottom: 2px solid #ced4da !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    input:focus,
    select:focus,
    .form-control:focus,
    .form-select:focus {
        outline: none !important;
        box-shadow: none !important;
        background-color: #ccdbf1;
        border-bottom: 2px solid #0d6efd !important;
        /* Blue focus line */
    }

    .form-group {
        margin-bottom: 28px;
    }

    label {
        display: block;
        margin-bottom: 10px;
        color: #1e293b;

        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.2px;
        font-family: Playfair Display, serif;
    }

    .required {
        color: #ef4444;
        margin-left: 2px;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        font-family: inherit;
        background: #ffffff;
        color: #1e293b;
        font-family: Playfair Display, serif;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    input::placeholder,
    textarea::placeholder {
        color: #94a3b8;
    }

    textarea {
        resize: vertical;

        width: 300px;
        font-family: Playfair Display, serif;
    }

    .time-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }


    .submit-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
        letter-spacing: 0.3px;

    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
    }

    .submit-btn:active {
        transform: translateY(0);

    }

    .success-message {
        display: none;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 18px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .success-message.show {
        display: block;
    }

    .info-text {
        font-size: 13px;
        color: #64748b;
        margin-top: 6px;
    }

    @media (max-width: 480px) {
        .time-grid {
            grid-template-columns: 1fr;
        }

        .header h1 {
            font-size: 28px;
        }



        .form-content {
            padding: 35px 25px;
        }
    }



    .modal-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;

    }

    .custom-btn-row {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .custom-btn-row .btn {
        width: 140px;
        height: 40px;
        border-radius: 6px;
    }
</style>
</head>

<body>
    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')