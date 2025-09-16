<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" 
      type="image/png" 
      href="{{asset($logo)}}">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative;
        }

        .login-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .login-container img.logo {
            display: block;
            margin: 0 auto 20px;
            width: 120px;
            /* حجم اللوغو */
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input {
            width: calc(100% - 20px);
            /* تقليل العرض ليتناسب مع الحاوية */
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #f7b500;
            /* اللون الأساسي (أصفر) */
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .login-btn:hover {
            background-color: #e0a400;
            /* لون أغمق للأصفر عند التمرير */
        }

        .error-message {
            color: red;
            text-align: left;
            margin-bottom: 10px;
        }

        /* إضافة صورة المطعم */
        .restaurant-image {
            position: absolute;
            right: 0;
            top: 0;
            width: 50%;
            height: 100%;
            background-image: url('restaurant-image.jpg');
            /* استبدل هذا المسار بالصورة الخاصة بالمطعم */
            background-size: cover;
            background-position: center;
            z-index: 0;
        }
    </style>
</head>

<body>

    <!-- صورة المطعم -->
    <div class="restaurant-image"></div>

    <!-- حاوية تسجيل الدخول -->
    <div class="login-container">
        <!-- Logo -->
        <img src="<?= asset($logo) ?>" alt="Restaurant Logo" class="logo">
        

        <h2>Login</h2>

        <!-- Form Login -->



        <form action="<?= route('login') ?>" method="POST">
            @if ($errors->has('wrong-credentials'))
                    <div class="error-message">
                        {{ $errors->first('wrong-credentials') }}
                    </div>
                @endif

            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email">
                @if ($errors->has('email'))
                    <div class="error-message">
                        {{ $errors->first('email') }}
                    </div>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
                @if ($errors->has('password'))
                    <div class="error-message">
                        {{ $errors->first('password') }}
                    </div>
                @endif


            </div>

            <button type="submit" class="login-btn">Login</button>


            <!-- Laravel CSRF Token -->



        </form>



    </div>

</body>

</html>
