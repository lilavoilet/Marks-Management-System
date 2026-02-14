<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHIPT - Smart Academic Performance Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Brand Colors */
        :root {
            --oxford-blue: #002147;
            --vivid-cyan: #00D9FF;
            --golden-yellow: #FFD700;
            --pure-white: #FFFFFF;
            --jet-black: #1a1a1a;
            --light-gray: #f5f5f5;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--jet-black);
            background-color: var(--pure-white);
        }

        /* ==================== HEADER / NAVIGATION ==================== */
        header {
            background-color: var(--oxford-blue);
            color: var(--pure-white);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            letter-spacing: 2px;
            color: var(--golden-yellow);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 3rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--pure-white);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--vivid-cyan);
        }

        .login-btn {
            background-color: var(--oxford-blue);
            border: 2px solid var(--vivid-cyan);
            color: var(--vivid-cyan);
            padding: 0.6rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .login-btn:hover {
            background-color: var(--vivid-cyan);
            color: var(--oxford-blue);
        }

        /* ==================== HERO SECTION ==================== */
        .hero {
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
            padding: 8rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background-color: var(--vivid-cyan);
            border-radius: 50%;
            opacity: 0.1;
            top: -100px;
            right: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-icon {
            font-size: 4rem;
            margin-bottom: 2rem;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            color: var(--pure-white);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.9rem 2.5rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: var(--pure-white);
            color: var(--oxford-blue);
        }

        .btn-primary:hover {
            background-color: var(--golden-yellow);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--pure-white);
            border: 2px solid var(--vivid-cyan);
        }

        .btn-secondary:hover {
            background-color: var(--vivid-cyan);
            color: var(--oxford-blue);
            transform: translateY(-2px);
        }

        /* ==================== ABOUT SECTION ==================== */
        .about {
            padding: 5rem 2rem;
            background-color: var(--light-gray);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: var(--oxford-blue);
            margin-bottom: 3rem;
            font-weight: 700;
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
            font-size: 1.1rem;
            line-height: 1.8;
            text-align: justify;
            color: var(--jet-black);
            border-left: 5px solid var(--golden-yellow);
            padding-left: 2rem;
        }

        /* ==================== FEATURES SECTION ==================== */
        .features {
            padding: 5rem 2rem;
            background-color: var(--pure-white);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--golden-yellow);
            margin-bottom: 1rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .feature-card h3 {
            color: var(--oxford-blue);
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--jet-black);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* ==================== STATISTICS BANNER ==================== */
        .stats-banner {
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
            padding: 4rem 2rem;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item h4 {
            font-size: 2.5rem;
            color: var(--golden-yellow);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* ==================== CTA SECTION ==================== */
        .cta-section {
            background: linear-gradient(135deg, var(--vivid-cyan) 0%, #00b8cc 100%);
            color: var(--jet-black);
            padding: 4rem 2rem;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.2rem;
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .cta-section .btn {
            background-color: var(--oxford-blue);
            color: var(--pure-white);
            padding: 1rem 3rem;
            font-size: 1.1rem;
        }

        .cta-section .btn:hover {
            background-color: var(--jet-black);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* ==================== FOOTER ==================== */
        footer {
            background-color: var(--oxford-blue);
            color: var(--pure-white);
            padding: 3rem 2rem 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h4 {
            color: var(--golden-yellow);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.7rem;
        }

        .footer-section a {
            color: var(--pure-white);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--vivid-cyan);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 768px) {
            .nav-links {
                gap: 1.5rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .cta-section h2 {
                font-size: 1.5rem;
            }

            .logo {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                gap: 1rem;
                font-size: 0.9rem;
            }

            .hero {
                padding: 4rem 1rem;
            }

            .hero h1 {
                font-size: 1.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 1rem;
            }

            .btn {
                width: 100%;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .about-content {
                border-left: 3px solid var(--golden-yellow);
                padding-left: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER / NAVIGATION -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">PHIPT</div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="register.php">Register</a></li>
                    <li><a href="login.php" class="login-btn">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-icon"><img src="image.jpg" alt="School Logo"></div>
            <h1>Smart Academic Performance Management for Modern Schools</h1>
            <p>PHIPT School Marks Management System helps schools record, analyze, and publish student results with accuracy, security, and efficiency.</p>
            <div class="hero-buttons">
                <button class="btn btn-primary" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'})">Get Started</button>
                <button class="btn btn-secondary" onclick="document.getElementById('features').scrollIntoView({behavior: 'smooth'})">Learn More</button>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">About PHIPT Marks Management System</h2>
            <div class="about-content">
                <p>
                    PHIPT is a centralized digital platform designed to simplify the recording and tracking of student academic performance.
                    It enables teachers to enter marks easily, administrators to monitor performance trends, and parents to stay informed about their children's progress in real time.
                    Our system prioritizes data security, accuracy, and user experience to provide a seamless academic management solution for modern educational institutions.
                </p>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Core Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><img src="data:image/jpeg;base64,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" alt="security icon"></div>
                    <h3>Secure Mark Entry</h3>
                    <p>Teachers can securely input and update student scores with role-based access control. Only authorized personnel can modify academic records.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQRweV9VI_w1Raw5YjIYD4dfy8B6U9mWCnFWCfbIrCM-yXS4VTbNbo_0Z5bTSe_NXw&s&ec=121528417" alt="icon"></div>
                    <h3>Automated Grade Calculation</h3>
                    <p>The system automatically calculates totals, averages, and grades to reduce errors and save time. Consistent grading across all courses.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><img src="data:image/png;base64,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" alt="icon"></div>
                    <h3>Performance Analytics</h3>
                    <p>Generate performance reports and visualize academic trends using clear dashboards. Identify student strengths and areas for improvement.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMwAAADACAMAAAB/Pny7AAAAaVBMVEXr7ewAAADu8O/x8/L19/bf4eCMjIyXmZhQUFDY2dnm6efn6Oinp6esrq2RkpKqqqq4uLi/v7/IyMj///8rKytISEh+fn7S0tJaWlpgYGA+Pj4JCQl3d3egoKAmJiYcHBw2NjYTExNtbW1vy47KAAAP10lEQVR4nO1cibaiuhKlMgAxDCEMAQRB/v8jX1XwDCp2n+722L3eZa91PV6CmE1q2FXEDoIdO3bs2LFjx44dO3bs2LFjx44dO3bs2LFjx44dO3bs2LFjx44dO3b858HoP/anF/nTC/w5mBBMa83wJeCC/+ZFOGeBXq/w9ygxoW0aZWE4jmGYjUbx36DDubTpiBehK9iD+Et0hEybGj5w7DL7q3Q4s9HSv13hHDe5/Bt0GCuGE5yXKE+TJsSXsAWoM/VLc+EyjAHmJcvTNB/D7gznLnk9G3YYZ6hGKzXjAb0wrYoBoCu+PhfGLVJZjKPPo8dJZccaTkvwm873u+A6nKBxaCYUzNZQxJg0Nczmy1PhdobaSPYWyRjeFzXiDXltHGA6AxgP19+JvLgaoCq+zGaCTt7EZB44XKzyOdP8GlgK53Tr/nHZwKy+xqZsoQ7uroE3BKZU/PEUvwymAKJt3+BygeHwFTNhEk52a9JlBvErDW2A4f6erhC2BvuVqYgQum1z4jB/3VT/FLgw/eY99RAZtI+YfkbZwwNrEgtkL7MzlsFw/2VvnsxdDOreFRi7cXVx9CvIPo1c3vIImpeREadTfvtlGIXkxTTEAOPniXPSXhKhg8+uII5HCmXKOYUjxOKgpVJ4FZ5s3azvAdNQq7uAmp+Ww8pGjFP8PhfUb6oo0rFZuiVMCsXenIEFx6PmeuyPVbyEY2pIAixt11jODCyv8hluoL36LqSSYCqHRnoOlAvfuHJdkGAh3TWd8bVL1IUnOxyPQRDBqY3n47u8qyY4O4FkXhXNRATLhxUwgVqRVAnKm8HPlMn6zWm4jE4wLU3jbz2KL4DWrEO0MoGsqsjZgqQ3nhNGqTEdDGX6upVBnwjfyHChDd36JVfCVtBZQTogBusnw3R4PIYF+QQXCO3SFqpkFT/kMwo6JXCIU1WEHxSizM99Ob7OZ8ruOIp1PlxFy0xaUaH/CttCn6DRiRbWPCHSaUoD8RHHmFAhVKt6KyswFhb9HsnWu1Ocjrz5uFvfTqYlMlhkqnyJj3AOi4vAImU2NZKjTvHzZagGxpuUgwoVV4NCspygju+SL3e4vhUefhWZDqKSqWSpT1jBpEp/3HiJmje2b2REcboNe3RODLSwmBkJw804UxUdru5i/zdBkBWMGHegCtXhqhXBGFYoyZuZsQjCDZmWQ4O2hYxzeYbmloycodPLxZC/Hz6ahTBnbqOpwkeIdAzOG1IDqSd1fYY7tzhcogmW+V0MZmqCgHWnV+lmXqD4ClFY3QoUP5jA6Gogt2aqO+MKUQfn6gxV9xjscH2bUmNpdnsBV4jD1L9KaaLOjGUG4+bX4coktgfup9X31OEYM8kZVaSXBCOXCV0KM2NfBhtSnypwiO/V3feAyGi0pu2vyyB3PdA7VAKxE47SeyY/Ps3kcEQyVBM9ENcoZ7pvmPcmSM6IHEK9MRXyE6NrcJzIVK3SPcQLRr02HJMxC4fQBnLwrlSeHpQAjC2vyzOoAJqyWLPFLVD/TwXGbgpGSCZW0bk6iLzrp0tnDCDRw5HIYAzpi62lOYy/0kf4Q5THyQjXnz/ZzhuYDKF1ZXSsS+8ztVtwFUi+jSi+mjAbG+idNzOfcPqNG4ILfw6/Ut09BVjVSq8g76tjVqD0Ogh7Ak+mrsIafLzy0syjPzXd2ZAVYYyuNvpSGOa6l3FhEmaMTGT594MJJUTK4lTdpyeyrGvXQt1FAcEf3C6PH5fT3wAMQzP3qbO5DQFML5j/fRYXJJmhbYYblcXSeGlh8ebFt6Q+l7BRdX8X/MowNO15uv1SrqDGfMicXxkdoRhQt44lncxh8LbH1tOvIUboX9c1YwIqjLxeEl+RQYIZLCjGUPkfycxGyO71DmOYLtewzg7dnZ1RMZS8sAVYxhDiXEVyOl4vDbcwk2uj7KLuCoal4U6tEN4TLsULczVzxgdA+fC6FiBqs94Jn9tO+tNUhDrDgPpEmMpbPben2N1HK1rSdD3MDqhXPz82YBQf7izvWyFq1E4l57JHX31vSpYOoA84L4sZQu6F5gLm3mKEmt49hSkso4v3czjDdXldy2ydgp7g3LhABFgyR6WfGMeEDj3jsugAuounRJTvbyNeAR9hEFMNBurL4yWsqVuqy15LBmvfjuSjLQ3+QemBtYBBvXIs0LdRsjRv9TwuTXfnNeElhFH3EvXqghXnogL/P2eY0xrNjLH7Bui3gXFuur43Kj2e0dTqMKRXODpuqnqwh/UsrYVby7TPH9VTZUqionXRYIk8imim9aDK9dwp1HVQZU5rm9rXkKH4KgJlzIKV4kCtgFPdiBiyMtBMuJxyy8FS4YUV2PUnMVHiYnFMNyEyOVXnRAi71P08z30bHQSKmRkH6igf3Qv3BnBtwgmsECoJw0QKNLGTDQRXaYIsmEqQjDDzdXDicprGtX8GVduG1KpB3aasMQU9N+dFBSZdYlymOFHsBY9pyJ4xlhXN+bhg7exFJIXkFubEamkSqiyRDKo01mAhx9+7/BzlWKd10sOxbVJlCtdhLuL+ElSMojbFaCaESwY03HZdnO8lpJRzNm3Q1GfnnMLQpJU7+E4Y9OE45gphc+OUpNg7rOcgpIqgstwtxzi0XNs8demM4xLPl2i6QdFCb/FsLnSyxGRtxm3VgM8C07YYmw5vXN9OpzxJUosFgUE/YWqa6Hi9hNTTz/M0LSTqBLzDpqCgpgymkZQVJmtGY3nhT8l6aIcsSR1XBuNIPeZJWij8ltzkwxH6QX1jqBYuWmJ00TYpTA2dK5LcMoWmRc3B2BTURD/FQ1LkKfqB3xxwbjNjWSlHjFSLsDhZW+QFt6k/pcDYXMXt0HQzHLsID6S5wVCXOGGxHILFfJfnYKyim19lhWO6wACgtEVP937iYMoKGdiso05nkxqldYBzxbzYd0M0khtAW+ap1RrVNNMuoVNY0XRrUV2FER05qKSQREYWSLaHOdLfInCEpN0ydSrJqaUxMSylxAkQGdSfnTFkcqNLYxgMhWZmmxMYFFzHM3JqCzhmBi3Mb1/ikgIe3hP0LmsSY5W0eUHhRR4CPFoYXCGmQqyiv4MN9fmhznJjHbJBRzGYKHWaEhltAVyOZNDkNM7F0nshcV0W6dKl7YYltCKBc4yWZMmt1+iNpybWhzsdBPgWX6nFhmTS3Mf4Q3rc7gT9GXiBa24PJknQcW1ADDroxEomiDE/JisZiZIRZxrocD5CbdIUvcPhTF1Q4n2eMCCYFJMIkcHLFqPP9S4vpE3e5QOFh5yaNIyjVEqfTAa/HOtdSgrSoY/mSptESZRmnozJT8DkOxm8tRiMVldIlC2KQnmXDtDgACZcHbKglQw9ZyIyyQ2ZtEgTX0Jg8fn0DuchIy5kAwyzP/onksE6LDZEBgViWL6TYYJUI5qkse0R8hKTKkcyChVzXWKiJBnmhMyNf1KzPjK/kAl8ycqIOrfe0LxgfXIjjbuZWkTondSbuZChPSMhBoCimYD5lcGhlEQb3v+24KIw8Rl69J9gfV5YM2TqhgrXp0/HtNDrxXF1bFJQGsV8JddohrxMnpO36HCrE/QnoAfaFHxw+S2lCElmxlAY1qniFmWIcoZuNaPEAXOMiREdS6VmOJFl9ZibjvOAS4YixqVD3FN4G3O/FC5Bt8ot6jq8OmYus5JhElMOjYeQPJeMjiCjzsua3I2jaIZTl+dTSHn+nGDqxkzPdYMaunVC44lWM5SQ41KTLO77xpXMpf7zmE4jzFjzSE5CB0kusMBfHTMUah0MGWhgBr+IdrBEh2dyoa6fb5tIi3C4RgdnpX881kmMahkdJQ2WQZ846hGgYFMaswkedyiLC5TF5MXK0ZmaqgjMU936WIo0XrC+o0F0EC19kJZS+h5dqJ9Lpl07KUyUfC0DvRpmqqpMOvXS14cBt/055Zc6mK1bnklje7wdfasiuasu16TB91HO3j+8/sFw1jyZTN371gNL8+tSOIK2JZv2U6bvDSh4iQsBqg4+Tietz98huD/7p/uZRX7cblr9Pplqrd3FdF1vMYeaC/MAt2GGaKHLPiNCF780k5hA54iuRgesGfBPuP1wmV32fQtzap9LRkHst1SJ021na8TEyKidtolzPOS+vca5adrT9kmb+8uYLNb0gtKjfjaZ1jurqG7IMBWNPkHD1ER3oP0yp8WKQCgq59qNU7IKNpqFeGEbn3xbDiP/6dlk1p0V92SCg4+bZTUlTB9uoCXt7u3TkkRq6KS8HccyYYbtr1yf81CgaJ/7ZIA5yplbZN6A+XNrDy9tkFtgHmKobXDfDcMQPZ7bbZd5I8NU92QyFgb9QzLcQrxd4vJDCNTq2w5atHNwc4TZ6kJGLk8mU6ybdh6TYRr6Tdun7XUhrus2UyY7cNsjn8m4Z5IJ0nWfy2MygainR49WuIHsQdqjKmm79vogEwxQ/PqMf4AEGt8ifkTGP2t61MJn6UNBIsbjsi283skErHmybI7WnQY/MDN0q0fPiX9AhjeQPPjQOxmMLc+VzeGa2X5gZrSt9tHQQzLkMg92qH8ig1/+6zP+ARqIfkYmaB85zWMyvKinBwnxE5notgH/h1jOyc/I8PCR0zwmIxLoHnSSPpFBv/r1GT8E3vV1Q9sPfCZI2jWxbow9IsOwiqyzn0SzQKSn9vfmvQmm59OlnDk/UgAR0A5Nkvj3H98kQ1WAXDZ2al4+ZCco/QjK5vlLv2P5KsZozYhiWDazMUOhGXbHSGJRecdmk4ywqVXp3Ef9A6Gphk5c3iXpUx9tXNpbeOH73UzrcZj1CHNbV/NyK0+2yJRhX/Vxj8ty2W17D/VtG08+fhiyPSyRTEF9vxrgdvPrBhmUclDT6XnZPmqL/bUfCdM2FMU1dSDGM9zI5w0yZQeDkApP1/SDm7817QcoYTLCNyQ0VlvXs7snw4IjKN8E4bSn8x/jEpS03XF9160J9gP3ZEQBp7U3IJLphfuYvghUxpd6BtXHcG1nG2TGt9/PiRf+juHrwHpmzUAfE33DBpnsQpjJ9snFylMgWq9FGSu/QoZWz3f40mp6akJ8DsjO0PEPUg63Gm2DTAK1ol94oAR4riJ+DlC/QZyn/vdBN4pnI5rJHk5dlqfL5obgvw/mnyPBuV++kDRF4X+Ag3LuuRXx08DU2PSQ2bvexZacEdLmUA2j/dcS5hsYPZ4xQrArvJO5PswFNRb/4j8C8lNgITA4dQUtBCcyQgTyegQLyH+ZC5Ye8ym+RjukgYFIm6a7GanO0b+XLj+Bqfi+yX9qO4i76n7g027TfxMknD9DFdkZjvT8fzDqZmy7NPqHwO5B+2hh8LvobkPDP4+7Tj9WyNX4t/6xn+fjFdstX4j/KzI7duzYsWPHjh07duzYsWPHjh07duzYsWPHjh07duzYsWPHjh07duzYsWPHjh3/KfwPE6frSGBN5TYAAAAASUVORK5CYII=" alt="icon"></div>
                    <h3>Parent & Student Access</h3>
                    <p>Parents and students can log in to view results, comments, and academic progress. Stay connected with educational milestones.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- STATISTICS BANNER -->
    <section class="stats-banner">
        <div class="stats-container">
            <div class="stat-item">
                <h4>100%</h4>
                <p>Accuracy in Grade Computation</p>
            </div>
            <div class="stat-item">
                <h4>Real-Time</h4>
                <p>Results Access</p>
            </div>
            <div class="stat-item">
                <h4>Bank-Grade</h4>
                <p>Security & Encryption</p>
            </div>
            <div class="stat-item">
                <h4>24/7</h4>
                <p>System Availability</p>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section" id="contact">
        <div class="container">
            <h2>Ready to Transform Academic Records Management?</h2>
            <a href="login.php" class="btn btn-primary" style="background-color: var(--oxford-blue); color: var(--pure-white); border: none;">Access the Portal</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Information</h4>
                    <ul>
                        <li>📧 info@phipt.edu</li>
                        <li>📞 +1 (555) 123-4567</li>
                        <li>📍 PHIPT School Campus<br>Blue pearl mile3 in Bamenda Cameroon</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025/2026 PHIPT School Marks Management System. All rights reserved. | Designed for Academic Excellence</p>
            </div>
        </div>
    </footer>
</body>
</html>
