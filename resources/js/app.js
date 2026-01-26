import './bootstrap';
import 'flowbite'
import Viewer from 'viewerjs'
import 'viewerjs/dist/viewer.css'

document.addEventListener('livewire:navigated', () => {
    document.querySelectorAll('.image-viewer').forEach(el => {
        if (el.dataset.viewerInit) return

        el.dataset.viewerInit = true
        new Viewer(el)
    })
})
