// Custom Cursor - Global Implementation
console.log('[Cursor] Script loaded from app.js');
console.log('[Cursor] Document ready state:', document.readyState);
console.log('[Cursor] Body exists:', !!document.body);
console.log('[Cursor] Initializing cursor (touch detection disabled)');
    
    let cursorDot = null;
    let cursorOutline = null;
    let mouseX = 0;
    let mouseY = 0;
    let outlineX = 0;
    let outlineY = 0;
    let animationFrameId = null;
    
    function initCustomCursor() {
        console.log('[Cursor] Initializing custom cursor...');
        
        // Remove existing cursor elements if any
        const existingDot = document.querySelector('.cursor-dot');
        const existingOutline = document.querySelector('.cursor-outline');
        if (existingDot) {
            console.log('[Cursor] Removing existing dot');
            existingDot.remove();
        }
        if (existingOutline) {
            console.log('[Cursor] Removing existing outline');
            existingOutline.remove();
        }
        
        // Create cursor elements
        cursorDot = document.createElement('div');
        cursorOutline = document.createElement('div');
        
        cursorDot.className = 'cursor-dot';
        cursorOutline.className = 'cursor-outline';
        
        // Ensure body exists
        if (!document.body) {
            console.error('[Cursor] Body element not found!');
            return;
        }
        
        document.body.appendChild(cursorDot);
        document.body.appendChild(cursorOutline);
        
        // ✅ Reset opacity setelah membuat elemen
        cursorDot.style.opacity = '1';
        cursorOutline.style.opacity = '1';
        
        console.log('[Cursor] Cursor elements created and appended to body');
        console.log('[Cursor] Dot element:', cursorDot);
        console.log('[Cursor] Outline element:', cursorOutline);
        
        // Track mouse position
        document.addEventListener('mousemove', function(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
            
            if (cursorDot) {
                cursorDot.style.left = mouseX + 'px';
                cursorDot.style.top = mouseY + 'px';
            }
        });
        
        // Smooth follow for outline
        function animateOutline() {
            outlineX += (mouseX - outlineX) * 0.15;
            outlineY += (mouseY - outlineY) * 0.15;
            
            if (cursorOutline) {
                cursorOutline.style.left = outlineX + 'px';
                cursorOutline.style.top = outlineY + 'px';
            }
            
            animationFrameId = requestAnimationFrame(animateOutline);
        }
        
        // Start animation
        if (animationFrameId) {
            cancelAnimationFrame(animationFrameId);
        }
        animateOutline();
        
        // Add hover effect on clickable elements
        function addHoverEffects() {
            const clickableElements = document.querySelectorAll('a, button, input, textarea, select, [role="button"], [wire\\:click], [onclick]');
            console.log('[Cursor] Adding hover effects to', clickableElements.length, 'elements');
            
            clickableElements.forEach(el => {
                el.removeEventListener('mouseenter', handleMouseEnter);
                el.removeEventListener('mouseleave', handleMouseLeave);
                el.addEventListener('mouseenter', handleMouseEnter);
                el.addEventListener('mouseleave', handleMouseLeave);
            });
        }
        
        function handleMouseEnter() {
            if (cursorDot) cursorDot.classList.add('cursor-hover');
            if (cursorOutline) cursorOutline.classList.add('cursor-hover');
        }
        
        function handleMouseLeave() {
            if (cursorDot) cursorDot.classList.remove('cursor-hover');
            if (cursorOutline) cursorOutline.classList.remove('cursor-hover');
        }
        
        addHoverEffects();
        
        // Re-add hover effects after Livewire updates
        if (typeof Livewire !== 'undefined') {
            console.log('[Cursor] Livewire detected - adding hooks');
            Livewire.hook('message.processed', () => {
                setTimeout(addHoverEffects, 100);
            });
        }
        
        // Also listen for livewire:navigated event
        document.addEventListener('livewire:navigated', () => {
            console.log('[Cursor] Livewire navigated - re-adding hover effects');
            setTimeout(addHoverEffects, 100);
        });
        
        // Hide default cursor - hanya body, tidak semua elemen (terlalu agresif)
        document.body.style.cursor = 'none';
        
        console.log('[Cursor] Default cursor hidden (body only)');
        
        // Hide custom cursor when leaving window
        document.addEventListener('mouseleave', () => {
            if (cursorDot) cursorDot.style.opacity = '0';
            if (cursorOutline) cursorOutline.style.opacity = '0';
        });
        
        document.addEventListener('mouseenter', () => {
            if (cursorDot) cursorDot.style.opacity = '1';
            if (cursorOutline) cursorOutline.style.opacity = '1';
        });
        
        console.log('[Cursor] ✅ Custom cursor initialized successfully!');
    }
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        console.log('[Cursor] Waiting for DOMContentLoaded...');
        document.addEventListener('DOMContentLoaded', initCustomCursor);
    } else {
        console.log('[Cursor] DOM already loaded, initializing immediately');
        initCustomCursor();
    }
    
// Re-initialize after Livewire navigation
document.addEventListener('livewire:navigated', () => {
    console.log('[Cursor] Livewire navigated - reinitializing cursor');
    initCustomCursor();
    // ✅ Reset opacity sebagai safety net
    setTimeout(() => {
        const dot = document.querySelector('.cursor-dot');
        const outline = document.querySelector('.cursor-outline');
        if (dot) dot.style.opacity = '1';
        if (outline) outline.style.opacity = '1';
        console.log('[Cursor] Opacity reset after navigation');
    }, 100);
});
