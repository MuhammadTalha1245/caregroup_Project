<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Group - Doctor Appointment System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2A6DFF;
            --primary-dark: #1A56E0;
            --secondary: #00C9A7;
            --accent: #FF6B8B;
            --dark: #1E293B;
            --light: #F8FAFC;
            --gray: #64748B;
            --light-gray: #E2E8F0;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: #ffffff;
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header Styles */
        header {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
        }
        
        .logo h1 {
            color: var(--dark);
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        nav ul li {
            position: relative;
        }
        
        nav ul li a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s;
            padding: 8px 0;
            font-size: 0.95rem;
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            transition: width 0.3s ease;
        }
        
        nav ul li a:hover::after {
            width: 100%;
        }
        
        nav ul li a:hover {
            color: var(--primary);
        }
        
        .auth-buttons {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
            font-size: 0.95rem;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: all 0.3s;
            z-index: -1;
        }
        
        .btn:hover::before {
            width: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(42, 109, 255, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(42, 109, 255, 0.4);
        }
        
        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(42, 109, 255, 0.3);
        }
        
        .btn-doctor {
            background: linear-gradient(135deg, var(--secondary), #00a88a);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 201, 167, 0.3);
        }
        
        .btn-doctor:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 201, 167, 0.4);
        }
        
        .btn-patient {
            background: linear-gradient(135deg, var(--accent), #e55a7c);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 139, 0.3);
        }
        
        .btn-patient:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 107, 139, 0.4);
        }
        
        /* Hero Section */
        .hero {
            background: 
                linear-gradient(135deg, rgba(42, 109, 255, 0.9), rgba(0, 201, 167, 0.85)),
                url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 140px 0 100px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 850px;
            margin: 0 auto;
        }
        
        .hero h2 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.3rem;
            margin: 0 auto 40px;
            max-width: 700px;
            opacity: 0.9;
            font-weight: 400;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .hero-btn {
            background: white;
            color: var(--primary);
            font-weight: 600;
            padding: 16px 36px;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
            transition: all 0.3s;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .hero-btn.secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
        }
        
        /* Login Options Section */
        .login-options {
            padding: 100px 0;
            background-color: var(--light);
        }
        
        .login-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }
        
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s;
        }
        
        .login-card:hover::before {
            transform: scaleX(1);
        }
        
        .login-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .login-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
        }
        
        .doctor-icon {
            background: linear-gradient(135deg, var(--secondary), #00a88a);
        }
        
        .patient-icon {
            background: linear-gradient(135deg, var(--accent), #e55a7c);
        }
        
        .login-card h3 {
            margin-bottom: 15px;
            color: var(--dark);
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .login-card p {
            color: var(--gray);
            margin-bottom: 30px;
            line-height: 1.7;
        }
        
        .login-features {
            text-align: left;
            margin-bottom: 30px;
        }
        
        .login-features li {
            margin-bottom: 12px;
            color: var(--gray);
            display: flex;
            align-items: center;
        }
        
        .login-features li i {
            margin-right: 10px;
            color: var(--primary);
            font-size: 0.9rem;
        }
        
        /* Stats Section */
        .stats {
            padding: 80px 0;
            background-color: white;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        
        .stat-card {
            text-align: center;
            padding: 30px 20px;
            background: var(--light);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .stat-text {
            color: var(--gray);
            font-weight: 500;
        }
        
        /* Features Section */
        .features {
            padding: 100px 0;
            background-color: var(--light);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 70px;
        }
        
        .section-title h2 {
            font-size: 2.8rem;
            color: var(--dark);
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.2rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }
        
        .feature-card {
            background-color: white;
            border-radius: 15px;
            padding: 50px 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            transition: transform 0.4s;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .feature-card h3 {
            margin-bottom: 20px;
            color: var(--dark);
            font-size: 1.6rem;
            font-weight: 600;
        }
        
        .feature-card p {
            color: var(--gray);
            line-height: 1.7;
        }
        
        /* How It Works Section */
        .how-it-works {
            padding: 100px 0;
            background: white;
        }
        
        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }
        
        .step {
            text-align: center;
            position: relative;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 25px;
            position: relative;
            z-index: 2;
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 30px;
            left: 60%;
            width: 80%;
            height: 2px;
            background: var(--light-gray);
            z-index: 1;
        }
        
        .step h3 {
            margin-bottom: 15px;
            color: var(--dark);
            font-size: 1.4rem;
            font-weight: 600;
        }
        
        .step p {
            color: var(--gray);
        }
        
        /* About Us Section */
        .about {
            padding: 100px 0;
            background-color: white;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            margin-bottom: 80px;
        }
        
        .about-text h3 {
            margin: 30px 0 15px;
            color: var(--dark);
            font-size: 1.6rem;
            font-weight: 600;
        }
        
        .about-text h3:first-child {
            margin-top: 0;
        }
        
        .about-text p {
            color: var(--gray);
            line-height: 1.7;
            margin-bottom: 20px;
        }
        
        .about-features {
            margin-top: 40px;
        }
        
        .about-feature {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }
        
        .about-feature i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-right: 20px;
            margin-top: 5px;
            min-width: 30px;
        }
        
        .about-feature h4 {
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .about-feature p {
            margin: 0;
            color: var(--gray);
            font-size: 0.95rem;
        }
        
        .about-image {
            display: flex;
            justify-content: center;
        }
        
        .image-placeholder {
            width: 100%;
            max-width: 400px;
            height: 400px;
            background: linear-gradient(135deg, var(--light), var(--light-gray));
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            border: 2px dashed var(--light-gray);
        }
        
        .image-placeholder i {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .image-placeholder p {
            color: var(--gray);
            font-weight: 500;
        }
        
        .values-section {
            text-align: center;
        }
        
        .values-section h3 {
            font-size: 2rem;
            margin-bottom: 50px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .value-card {
            background-color: var(--light);
            padding: 40px 30px;
            border-radius: 15px;
            transition: all 0.3s;
            text-align: center;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .value-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
        }
        
        .value-card h4 {
            margin-bottom: 15px;
            color: var(--dark);
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .value-card p {
            color: var(--gray);
            line-height: 1.6;
        }
        
        /* User Sections */
        .user-sections {
            padding: 120px 0;
            background: linear-gradient(135deg, #f8faff, #f0f7ff);
        }
        
        .user-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 60px;
            background: white;
            border-radius: 15px;
            padding: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .tab-btn {
            padding: 18px 30px;
            background-color: transparent;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            border-radius: 10px;
            color: var(--dark);
            flex: 1;
            font-size: 1rem;
        }
        
        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 4px 15px rgba(42, 109, 255, 0.3);
        }
        
        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .tab-content.active {
            display: block;
        }
        
        .user-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .user-feature {
            background-color: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }
        
        .user-feature::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.4s;
        }
        
        .user-feature:hover::before {
            transform: scaleY(1);
        }
        
        .user-feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .user-feature h4 {
            margin-bottom: 20px;
            color: var(--primary);
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            font-weight: 600;
        }
        
        .user-feature h4 i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 40px;
            height: 40px;
            background: rgba(42, 109, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }
        
        /* Services Section */
        .services {
            padding: 100px 0;
            background-color: var(--light);
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }
        
        .service-card {
            background-color: white;
            border-radius: 15px;
            padding: 50px 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }
        
        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s;
        }
        
        .service-card:hover::before {
            transform: scaleX(1);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            transition: transform 0.4s;
        }
        
        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .service-card h3 {
            margin-bottom: 20px;
            color: var(--dark);
            font-size: 1.6rem;
            font-weight: 600;
        }
        
        .service-card p {
            color: var(--gray);
            line-height: 1.7;
            margin-bottom: 25px;
        }
        
        .service-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .service-link:hover {
            gap: 12px;
            color: var(--primary-dark);
        }
        
        /* Testimonials Section */
        .testimonials {
            padding: 100px 0;
            background: white;
        }
        
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }
        
        .testimonial-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }
        
        .testimonial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s;
        }
        
        .testimonial-card:hover::before {
            transform: scaleX(1);
        }
        
        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 25px;
            color: var(--gray);
            line-height: 1.7;
            position: relative;
            padding-left: 25px;
        }
        
        .testimonial-text::before {
            content: '"';
            position: absolute;
            left: 0;
            top: -10px;
            font-size: 3rem;
            color: var(--primary);
            opacity: 0.3;
            font-family: Georgia, serif;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .author-info h4 {
            margin-bottom: 5px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .author-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .cta h2 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .cta p {
            max-width: 600px;
            margin: 0 auto 40px;
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .cta-btn {
            background: white;
            color: var(--primary);
            font-weight: 600;
            padding: 18px 40px;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
            transition: all 0.3s;
            cursor: pointer;
            font-size: 1.1rem;
        }
        
        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 80px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 50px;
            margin-bottom: 50px;
        }
        
        .footer-column h3 {
            margin-bottom: 25px;
            font-size: 1.3rem;
            position: relative;
            display: inline-block;
            font-weight: 600;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
        }
        
        .footer-column p {
            color: #bbb;
            margin-bottom: 20px;
            line-height: 1.7;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 15px;
        }
        
        .footer-column ul li a {
            color: #bbb;
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .footer-column ul li a i {
            margin-right: 10px;
            font-size: 0.9rem;
            width: 20px;
            text-align: center;
        }
        
        .footer-column ul li a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s;
        }
        
        .social-link:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #444;
            color: #bbb;
            font-size: 0.9rem;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h2 {
                font-size: 2.8rem;
            }
            
            .section-title h2 {
                font-size: 2.4rem;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }
            
            nav ul {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .auth-buttons {
                margin-top: 10px;
            }
            
            .hero {
                padding: 120px 0 80px;
            }
            
            .hero h2 {
                font-size: 2.3rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .user-tabs {
                flex-direction: column;
                border-radius: 15px;
            }
            
            .tab-btn {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .cta h2 {
                font-size: 2.2rem;
            }
            
            .step:not(:last-child)::after {
                display: none;
            }
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .image-placeholder {
                height: 300px;
            }
            
            .values-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .hero h2 {
                font-size: 2rem;
            }
            
            .features-grid,
            .services-grid,
            .testimonials-grid,
            .login-container {
                grid-template-columns: 1fr;
            }
            
            .feature-card,
            .service-card,
            .testimonial-card,
            .login-card {
                padding: 40px 25px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <h1>Care Group</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#login">Login</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#user-sections">For Users</a></li>
                    <li><a href="#services">Services</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="panel/doctor.php">
                <button class="btn btn-doctor" onclick="showDoctorLogin()">
                    <i class="fas fa-user-md"></i> Doctor Login
                </button>
    </a>
                <a href="panel/patient.php">
                <button class="btn btn-patient" onclick="showPatientLogin()">
                    <i class="fas fa-user-injured"></i> Patient Login
                </button>
    </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container hero-content">
            <h2>Streamlined Doctor Appointment System</h2>
            <p>Connecting patients with healthcare professionals through our modern, easy-to-use appointment management platform.</p>
            <div class="hero-buttons">
            <a href= "panel/patient.php"><button class="hero-btn" onclick="showPatientLogin()">Patient Login</button></a>
            <a href= "panel/doctor.php"><button class="hero-btn secondary" onclick="showDoctorLogin()">Doctor Login</button></a>
            </div>
        </div>
    </section>

    <!-- Login Options Section -->
    <section class="login-options" id="login">
        <div class="container">
            <div class="section-title">
                <h2>Access Your Account</h2>
                <p>Choose your login type to access the Care Group platform</p>
            </div>
            
            <div class="login-container">
                <div class="login-card">
                    <div class="login-icon doctor-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Doctor Login</h3>
                    <p>Access your professional dashboard to manage appointments, update availability, and view patient information.</p>
                    
                    <ul class="login-features">
                        <li><i class="fas fa-check"></i> Manage your appointment schedule</li>
                        <li><i class="fas fa-check"></i> Update your availability</li>
                        <li><i class="fas fa-check"></i> View patient medical history</li>
                        <li><i class="fas fa-check"></i> Access professional tools</li>
                    </ul>
                  <a href="panel/doctor.php">  
                    <button class="btn btn-doctor" onclick="showDoctorLogin()" style="width: 100%;">
                        <i class="fas fa-sign-in-alt"></i> Doctor Login
                    </button>
    </a>
                </div>
                
                <div class="login-card">
                    <div class="login-icon patient-icon">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <h3>Patient Login</h3>
                    <p>Access your personal health portal to book appointments, view medical records, and communicate with your doctors.</p>
                    
                    <ul class="login-features">
                        <li><i class="fas fa-check"></i> Book and manage appointments</li>
                        <li><i class="fas fa-check"></i> View your medical records</li>
                        <li><i class="fas fa-check"></i> Communicate with healthcare providers</li>
                        <li><i class="fas fa-check"></i> Access test results</li>
                    </ul>
                    <a href="panel/patient.php">            
                    <button class="btn btn-patient" onclick="showPatientLogin()" style="width: 100%;">
                        <i class="fas fa-sign-in-alt"></i> Patient Login
                    </button>
    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-number">500+</div>
                <div class="stat-text">Qualified Doctors</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-hospital-user"></i>
                </div>
                <div class="stat-number">10K+</div>
                <div class="stat-text">Happy Patients</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number">50K+</div>
                <div class="stat-text">Appointments Booked</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-award"></i>
                </div>
                <div class="stat-number">15+</div>
                <div class="stat-text">Years Experience</div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Our Platform Features</h2>
                <p>Designed to streamline healthcare management for all stakeholders</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Find the Right Doctor</h3>
                    <p>Search through our network of qualified healthcare professionals by specialty, location, and availability.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>24/7 Booking</h3>
                    <p>Book appointments anytime, anywhere with our easy-to-use online scheduling system.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Smart Reminders</h3>
                    <p>Receive automated reminders via email and SMS so you never miss an appointment.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>How It Works</h2>
                <p>Booking an appointment with Care Group is simple and straightforward</p>
            </div>
            
            <div class="steps-container">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Search for a Doctor</h3>
                    <p>Find the right healthcare professional based on specialty, location, or availability.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Book an Appointment</h3>
                    <p>Select your preferred date and time from the available slots.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Receive Confirmation</h3>
                    <p>Get instant confirmation and reminders for your scheduled appointment.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Visit the Doctor</h3>
                    <p>Attend your appointment and receive the care you need.</p>
                </div>
            </div>
        </div>
    </section>

         <!-- About Us Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="section-title">
                <h2>About Care Group</h2>
                <p>Your trusted partner in healthcare management and appointment scheduling</p>
            </div>
            
            <?php
            // Include your existing database connection
            include 'db/dbpdo.php';
            
            try {
                // Fetch active about sections from website_content table
                $stmt = $pdo->prepare("
                    SELECT * FROM website_content 
                    WHERE is_active = 1 
                    ORDER BY display_order ASC
                ");
                $stmt->execute();
                $aboutSections = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            } catch(PDOException $e) {
                // If database query fails, use empty array
                $aboutSections = [];
                error_log("About sections query failed: " . $e->getMessage());
            }
            
            // Organize sections by type based on your actual database structure
            $mission = [];
            $vision = [];
            $values = [];
            $history = [];
            $team = [];
            $stats = [];
            $whyChoose = [];
            $teamMembers = [];
            $whyPoints = [];
            $contact = [];
            
            foreach($aboutSections as $section) {
                switch($section['page_section']) {
                    case 'about_mission':
                        $mission[] = $section;
                        break;
                    case 'about_vision':
                        $vision[] = $section;
                        break;
                    case 'about_values':
                        $values[] = $section;
                        break;
                    case 'about_history':
                        $history[] = $section;
                        break;
                    case 'about_team':
                        $team[] = $section;
                        break;
                    case 'about_stats':
                        $stats[] = $section;
                        break;
                    case 'about_why_choose':
                        $whyChoose[] = $section;
                        break;
                    case 'team_member':
                        $teamMembers[] = $section;
                        break;
                    case 'why_point':
                        $whyPoints[] = $section;
                        break;
                    case 'about_contact':
                        $contact[] = $section;
                        break;
                }
            }
            ?>
            
            <!-- Mission and Vision Section -->
            <div class="about-content">
                <div class="about-text">
                    <!-- Mission Section -->
                    <?php if (!empty($mission)): ?>
                        <?php foreach($mission as $missionItem): ?>
                            <h3><?php echo htmlspecialchars($missionItem['title']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($missionItem['content'])); ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <!-- Vision Section -->
                    <?php if (!empty($vision)): ?>
                        <?php foreach($vision as $visionItem): ?>
                            <h3><?php echo htmlspecialchars($visionItem['title']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($visionItem['content'])); ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <!-- Why Choose Us Section -->
                    <?php if (!empty($whyChoose)): ?>
                        <?php foreach($whyChoose as $whyItem): ?>
                            <h3><?php echo htmlspecialchars($whyItem['title']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($whyItem['content'])); ?></p>
                        <?php endforeach; ?>
                        
                        <?php if (!empty($whyPoints)): ?>
                            <div class="about-features">
                                <?php foreach($whyPoints as $point): ?>
                                    <div class="about-feature">
                                        <i class="fas fa-check-circle"></i>
                                        <div>
                                            <h4><?php echo htmlspecialchars($point['title']); ?></h4>
                                            <p><?php echo nl2br(htmlspecialchars($point['content'])); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
                <div class="about-image">
                    <?php 
                    // Use history image if available, otherwise use default placeholder
                    $historyImage = !empty($history[0]['image_url']) ? $history[0]['image_url'] : null;
                    ?>
                    <?php if ($historyImage): ?>
                        <img src="<?php echo htmlspecialchars($historyImage); ?>" alt="Care Group History" style="width:100%; border-radius:20px; max-height:400px; object-fit:cover;">
                    <?php else: ?>
                        <div class="image-placeholder">
                            <i class="fas fa-hospital-user"></i>
                            <p>About Care Group</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Values Section -->
            <?php if (!empty($values)): ?>
                <div class="values-section">
                    <?php foreach($values as $valueItem): ?>
                        <h3><?php echo htmlspecialchars($valueItem['title']); ?></h3>
                        <p style="max-width: 800px; margin: 0 auto 40px; color: var(--gray); text-align: center;">
                            <?php echo nl2br(htmlspecialchars($valueItem['content'])); ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Stats Section -->
            <?php if (!empty($stats)): ?>
                <div class="stats-section" style="margin: 60px 0;">
                    <?php foreach($stats as $statItem): ?>
                        <h3 style="text-align: center; margin-bottom: 40px; color: var(--dark);"><?php echo htmlspecialchars($statItem['title']); ?></h3>
                        <p style="text-align: center; color: var(--gray); max-width: 800px; margin: 0 auto;">
                            <?php echo nl2br(htmlspecialchars($statItem['content'])); ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Team Section -->
            <?php if (!empty($team) || !empty($teamMembers)): ?>
                <div class="team-section" style="margin: 80px 0;">
                    <?php if (!empty($team)): ?>
                        <?php foreach($team as $teamItem): ?>
                            <h3 style="text-align: center; margin-bottom: 50px; color: var(--dark);"><?php echo htmlspecialchars($teamItem['title']); ?></h3>
                            <p style="text-align: center; color: var(--gray); max-width: 800px; margin: 0 auto 50px;">
                                <?php echo nl2br(htmlspecialchars($teamItem['content'])); ?>
                            </p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <?php if (!empty($teamMembers)): ?>
                        <div class="team-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                            <?php foreach($teamMembers as $member): ?>
                                <div class="team-card" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center;">
                                    <?php if (!empty($member['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($member['image_url']); ?>" alt="<?php echo htmlspecialchars($member['title']); ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px;">
                                    <?php else: ?>
                                        <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                                            <i class="fas fa-user-md"></i>
                                        </div>
                                    <?php endif; ?>
                                    <h4 style="color: var(--dark); margin-bottom: 10px;"><?php echo htmlspecialchars($member['title']); ?></h4>
                                    <p style="color: var(--gray); line-height: 1.6;"><?php echo nl2br(htmlspecialchars($member['content'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <!-- Contact Section -->
            <?php if (!empty($contact)): ?>
                <div class="contact-section" style="margin: 60px 0; text-align: center;">
                    <?php foreach($contact as $contactItem): ?>
                        <h3 style="color: var(--dark); margin-bottom: 20px;"><?php echo htmlspecialchars($contactItem['title']); ?></h3>
                        <p style="color: var(--gray); max-width: 600px; margin: 0 auto 30px;">
                            <?php echo nl2br(htmlspecialchars($contactItem['content'])); ?>
                        </p>
                        <button class="btn btn-primary" onclick="scrollToContact()">Contact Us</button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- User Sections -->
    <section class="user-sections" id="user-sections">
        <div class="container">
            <div class="section-title">
                <h2>Tailored Solutions</h2>
                <p>Specialized features designed for each user type</p>
            </div>
            
            <div class="user-tabs">
                <button class="tab-btn active" onclick="openTab('admin-tab')">Administrator</button>
                <button class="tab-btn" onclick="openTab('doctor-tab')">Doctor</button>
                <button class="tab-btn" onclick="openTab('patient-tab')">Patient</button>
            </div>
            
            <div id="admin-tab" class="tab-content active">
                <div class="user-features">
                    <div class="user-feature">
                        <h4><i class="fas fa-database"></i> Database Management</h4>
                        <p>Add, modify, and delete cities, doctors, and patients in the master database with comprehensive oversight.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-users-cog"></i> User Management</h4>
                        <p>Create and manage user accounts and logins for all system users with role-based permissions.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-edit"></i> Content Management</h4>
                        <p>Manage all information and details displayed on the website with an intuitive content editor.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-tachometer-alt"></i> System Oversight</h4>
                        <p>Full administrative control over the healthcare management system with analytics and reporting.</p>
                    </div>
                </div>
            </div>
            
            <div id="doctor-tab" class="tab-content">
                <div class="user-features">
                    <div class="user-feature">
                        <h4><i class="fas fa-lock"></i> Secure Login</h4>
                        <p>Access the system securely with unique username and password with two-factor authentication.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-user-md"></i> Profile Management</h4>
                        <p>View, add details to, and modify your professional profile with specialty and certification tracking.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-calendar-check"></i> Appointment Management</h4>
                        <p>View all scheduled appointments with patient details, medical history, and appointment notes.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-calendar-alt"></i> Availability Scheduling</h4>
                        <p>Update your availability for days, weeks, or months in advance with an intuitive calendar interface.</p>
                    </div>
                </div>
            </div>
            
            <div id="patient-tab" class="tab-content">
                <div class="user-features">
                    <div class="user-feature">
                        <h4><i class="fas fa-user-plus"></i> Easy Registration</h4>
                        <p>Create your account with a unique user ID for system access in just a few simple steps.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-search"></i> Doctor Search</h4>
                        <p>Find healthcare professionals based on location, specialty, availability, and patient ratings.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-calendar-plus"></i> Appointment Booking</h4>
                        <p>Book appointments with doctors based on their availability with instant confirmation.</p>
                    </div>
                    <div class="user-feature">
                        <h4><i class="fas fa-tachometer-alt"></i> Personal Dashboard</h4>
                        <p>Manage your appointments, medical records, and healthcare information in one convenient location.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Comprehensive healthcare solutions designed for modern medical needs</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Doctor Discovery</h3>
                    <p>Find the right healthcare professional based on specialty, location, availability, and patient reviews.</p>
                    <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Appointment Scheduling</h3>
                    <p>Easy and convenient booking system for patients and efficient management for healthcare providers.</p>
                    <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Healthcare Analytics</h3>
                    <p>Comprehensive reporting and analytics for administrators to optimize healthcare delivery and resource allocation.</p>
                    <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Users Say</h2>
                <p>Hear from administrators, doctors, and patients using our platform</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">As a hospital administrator, this system has revolutionized how we manage our healthcare services. The comprehensive tools save us hours of work each week and improve patient satisfaction significantly.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JS</div>
                        <div class="author-info">
                            <h4>John Smith</h4>
                            <p>Hospital Administrator</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">The appointment management system has made my practice so much more efficient. I can easily track my schedule and availability, and my patients love the seamless booking experience.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">DR</div>
                        <div class="author-info">
                            <h4>Dr. Rachel Johnson</h4>
                            <p>Cardiologist</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">Finding and booking appointments with specialists has never been easier. The platform is intuitive and saves me so much time. I can easily manage all my family's healthcare needs in one place.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MP</div>
                        <div class="author-info">
                            <h4>Michael Peterson</h4>
                            <p>Patient</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container cta-content">
            <h2>Ready to Transform Your Healthcare Experience?</h2>
            <p>Join thousands of healthcare professionals and patients using our platform to streamline medical services and improve outcomes.</p>
            <button class="cta-btn" onclick="showPatientLogin()">Get Started Today</button>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Care Group</h3>
                    <p>Simplifying healthcare appointments through our modern, easy-to-use booking platform designed for patients and doctors alike.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#about"><i class="fas fa-chevron-right"></i> About</a></li>
                        <li><a href="#login"><i class="fas fa-chevron-right"></i> Login</a></li>
                        <li><a href="#features"><i class="fas fa-chevron-right"></i> Features</a></li>
                        <li><a href="#how-it-works"><i class="fas fa-chevron-right"></i> How It Works</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Specialties</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-heartbeat"></i> Cardiology</a></li>
                        <li><a href="#"><i class="fas fa-allergies"></i> Dermatology</a></li>
                        <li><a href="#"><i class="fas fa-baby"></i> Pediatrics</a></li>
                        <li><a href="#"><i class="fas fa-bone"></i> Orthopedics</a></li>
                        <li><a href="#"><i class="fas fa-brain"></i> Neurology</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> 123 Health Street, Medical City</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> +1 (555) 123-4567</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@caregroup.com</a></li>
                        <li><a href="#"><i class="fas fa-clock"></i> Mon - Fri: 8:00 AM - 8:00 PM</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Care Group. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Tab functionality
        function openTab(tabId) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.tab-btn');
            tabButtons.forEach(button => {
                button.classList.remove('active');
            });
            
            // Show the selected tab content
            document.getElementById(tabId).classList.add('active');
            
            // Add active class to the clicked button
            event.currentTarget.classList.add('active');
        }
        
        // Login functionality
       // function showDoctorLogin() {
         //   alert('Doctor login functionality would be implemented here');
            // In a real implementation, this would redirect to doctor login page
        //}
        
        //function showPatientLogin() {
          //  alert('Patient login functionality would be implemented here');
            // In a real implementation, this would redirect to patient login page
       // }
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
                header.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
                header.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });
        
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe elements for animation
            const animatedElements = document.querySelectorAll('.feature-card, .service-card, .testimonial-card, .stat-card, .user-feature, .step, .login-card, .value-card');
            animatedElements.forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(element);
            });
        });
    // Add this to your existing JavaScript
function scrollToContact() {
    const contactSection = document.querySelector('footer');
    if (contactSection) {
        window.scrollTo({
            top: contactSection.offsetTop,
            behavior: 'smooth'
        });
    }
}
    </script>
</body>
</html>