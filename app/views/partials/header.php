<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            min-height: 100vh;
            color: #1f2937;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            padding: 32px;
        }

        .auth-container {
            max-width: 460px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            padding: 32px;
        }

        h1, h2, h3 {
            color: #111827;
            margin-bottom: 16px;
        }

        h2 {
            font-size: 28px;
        }

        h3 {
            margin-top: 28px;
            font-size: 20px;
        }

        p {
            margin-top: 14px;
            color: #4b5563;
        }

        label {
            display: block;
            margin-bottom: 8px;
            margin-top: 16px;
            font-weight: 600;
            color: #374151;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            outline: none;
            font-size: 15px;
            transition: 0.2s ease;
            background: #f9fafb;
        }

        input:focus {
            border-color: #6366f1;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
        }

        button {
            margin-top: 18px;
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            background: #4f46e5;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        button:hover {
            background: #4338ca;
            transform: translateY(-1px);
        }

        a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .top-bar h2 {
            margin-bottom: 0;
        }

        .logout-link {
            background: #111827;
            color: white;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
        }

        .logout-link:hover {
            background: #000000;
            text-decoration: none;
        }

        .card {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
        }

        .message {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: 500;
        }

        .success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            overflow: hidden;
            border-radius: 14px;
            background: white;
        }

        th {
            background: #111827;
            color: white;
            text-align: left;
            padding: 14px;
            font-size: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .delete-link {
            color: #dc2626;
            font-weight: 700;
        }

        .delete-link:hover {
            color: #b91c1c;
        }

        .muted {
            color: #6b7280;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 14px;
            align-items: end;
        }

        .form-grid .field {
            display: flex;
            flex-direction: column;
        }

        .form-grid button {
            margin-top: 0;
            height: 46px;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .container,
            .auth-container {
                padding: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .top-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 14px;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                overflow: hidden;
                background: #fff;
            }

            td {
                border-bottom: 1px solid #f3f4f6;
            }
        }
    </style>
</head>
<body>