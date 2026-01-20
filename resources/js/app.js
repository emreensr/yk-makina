// app.js
import intersect from '@alpinejs/intersect'
import collapse from '@alpinejs/collapse'

document.addEventListener('alpine:init', () => {
    Alpine.plugin(intersect)
    Alpine.plugin(collapse)
})
