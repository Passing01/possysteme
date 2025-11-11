<!-- Overlay de fond pour le menu mobile -->
<div x-show="mobileMenu" 
     class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileMenu = false">
</div>