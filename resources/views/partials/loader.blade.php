<div id="pageLoader" class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#0EA5E9] transition-opacity duration-500">
    <div class="text-center px-5">
        
        <!-- Logo - Slower bounce -->
        <img src="{{ asset('images/logo.png') }}"
             onerror="this.src='https://placehold.co/100x100/white/0EA5E9?text=✝'"
             class="w-32 h-32 md:w-48 md:h-48 mx-auto mb-8"
             style="animation: slowBounce 2s ease-in-out infinite"
             alt="Diocese of Mzuzu Logo">
        
        <!-- Loading Text -->
        <p class="text-white font-medium text-xl md:text-3xl">
            Loading
            <span class="inline-flex gap-1">
                <span class="dot1">.</span>
                <span class="dot2">.</span>
                <span class="dot3">.</span>
            </span>
        </p>
        
      
    </div>
</div>

<style>
    @keyframes slowBounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-15px);
        }
    }
    
    @keyframes bounceDot {
        0%, 60%, 100% {
            transform: translateY(0);
            opacity: 0.5;
        }
        30% {
            transform: translateY(-12px);
            opacity: 1;
        }
    }
    
    .dot1, .dot2, .dot3 {
        display: inline-block;
        font-size: 40px;
        font-weight: bold;
        animation: bounceDot 1.4s infinite ease-in-out;
    }
    
    .dot1 {
        animation-delay: 0s;
    }
    
    .dot2 {
        animation-delay: 0.2s;
    }
    
    .dot3 {
        animation-delay: 0.4s;
    }
</style>

<script>
    // Hide loader when page is fully loaded
    window.addEventListener('load', function() {
        const loader = document.getElementById('pageLoader');
        if (loader) {
            setTimeout(function() {
                loader.style.opacity = '0';
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }, 800);
        }
    });
</script>