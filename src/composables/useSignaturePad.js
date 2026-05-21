import { ref } from 'vue'

export function useSignaturePad() {
  const sigCanvas = ref(null)
  const hasSig = ref(false)
  let drawing = false
  let ctx = null

  function initCanvas() {
    if (!sigCanvas.value) return
    ctx = sigCanvas.value.getContext('2d')
    ctx.clearRect(0, 0, sigCanvas.value.width, sigCanvas.value.height)
    ctx.strokeStyle = '#111827'
    ctx.lineWidth = 2.2
    ctx.lineCap = 'round'
    ctx.lineJoin = 'round'
    hasSig.value = false
  }

  function getPos(e) {
    const canvas = sigCanvas.value
    const r = canvas.getBoundingClientRect()
    const scaleX = canvas.width / r.width
    const scaleY = canvas.height / r.height
    return { x: (e.clientX - r.left) * scaleX, y: (e.clientY - r.top) * scaleY }
  }

  function getTouchPos(e) {
    const canvas = sigCanvas.value
    const r = canvas.getBoundingClientRect()
    const t = e.touches[0]
    const scaleX = canvas.width / r.width
    const scaleY = canvas.height / r.height
    return { x: (t.clientX - r.left) * scaleX, y: (t.clientY - r.top) * scaleY }
  }

  function startDraw(e) {
    if (!ctx) return
    drawing = true
    const pos = getPos(e)
    ctx.beginPath()
    ctx.moveTo(pos.x, pos.y)
  }

  function draw(e) {
    if (!drawing || !ctx) return
    const pos = getPos(e)
    ctx.lineTo(pos.x, pos.y)
    ctx.stroke()
    hasSig.value = true
  }

  function stopDraw() { drawing = false }

  function startDrawTouch(e) {
    if (!ctx) return
    drawing = true
    const pos = getTouchPos(e)
    ctx.beginPath()
    ctx.moveTo(pos.x, pos.y)
  }

  function drawTouch(e) {
    if (!drawing || !ctx) return
    const pos = getTouchPos(e)
    ctx.lineTo(pos.x, pos.y)
    ctx.stroke()
    hasSig.value = true
  }

  function clearSig() {
    if (ctx) ctx.clearRect(0, 0, sigCanvas.value.width, sigCanvas.value.height)
    hasSig.value = false
  }

  return {
    sigCanvas, hasSig,
    initCanvas, clearSig,
    startDraw, draw, stopDraw,
    startDrawTouch, drawTouch,
  }
}
