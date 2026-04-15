<!DOCTYPE html>
<html>
<head>
    <title>Loading Absensi Guru</title>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* Particle Background */
        canvas {
            position: absolute;
            top: 0;
            left: 0;
        }

        .content {
            text-align: center;
            color: white;
            z-index: 2;
            animation: fadeIn 2s ease-in-out;
        }

        .logo {
            font-size: 40px;
            font-weight: bold;
            letter-spacing: 3px;
            animation: zoomIn 2s ease;
        }

        .subtitle {
            margin-top: 10px;
            opacity: 0.8;
            font-size: 14px;
        }

        /* Progress Bar */
        .progress-container {
            width: 250px;
            height: 6px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            margin: 30px auto 0;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: #00f2fe;
            animation: load 3s linear forwards;
        }

        @keyframes load {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        @keyframes zoomIn {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<div class="content">
    <div class="logo">📚 ABSENSI GURU</div>
    <div class="subtitle">Sistem Informasi Modern & Profesional</div>

    <div class="progress-container">
        <div class="progress-bar"></div>
    </div>
</div>

<script>
    // Redirect setelah 3 detik
    setTimeout(function(){
        window.location.href = "index.php";
    }, 3000);

    // Particle Animation
    const canvas = document.getElementById("particles");
    const ctx = canvas.getContext("2d");

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    let particlesArray = [];

    class Particle {
        constructor(){
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 3 + 1;
            this.speedX = Math.random() * 1 - 0.5;
            this.speedY = Math.random() * 1 - 0.5;
        }

        update(){
            this.x += this.speedX;
            this.y += this.speedY;

            if(this.x < 0 || this.x > canvas.width){
                this.speedX *= -1;
            }
            if(this.y < 0 || this.y > canvas.height){
                this.speedY *= -1;
            }
        }

        draw(){
            ctx.fillStyle = "rgba(255,255,255,0.8)";
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function init(){
        for(let i = 0; i < 80; i++){
            particlesArray.push(new Particle());
        }
    }

    function animate(){
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particlesArray.forEach(p => {
            p.update();
            p.draw();
        });
        requestAnimationFrame(animate);
    }

    init();
    animate();
</script>

</body>
</html>