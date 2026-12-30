// The immersive example: walk around a made-up pottery shop, pick a glaze and
// shape a pot. Built like the arcade on the studio's portfolio.
import * as THREE from './vendor/three.js';
import { createShop, GLAZES, ROOM } from './shop.js';

const byId = (id) => document.getElementById(id);
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
const touch = matchMedia('(pointer: coarse)').matches;

const EYE_HEIGHT = 1.62;
const WALK_SPEED = 3.4;
const player = { x: 0.9, z: 5.4, yaw: 0.14, pitch: -0.06 };
const keys = new Set();
const stick = { x: 0, y: 0 };
let trip = null; // an automatic walk to a stop
let nearby = null;

// Where each stop is, and where you stand to look at it.
const stops = [
  { id: 'mug', x: 0, z: -1.4, stand: { x: 0, z: 0.75, pitch: -0.2 } },
  { id: 'wheel', x: 3.3, z: -4.2, stand: { x: 2.5, z: -2.2, pitch: -0.24 } },
  { id: 'visit', x: -3.5, z: -4.3, stand: { x: -2.45, z: -2.35, pitch: -0.26 } },
];
const solids = [[0, -1.4, 1.35], [3.3, -4.2, 1.15], [4.35, -4.65, 0.7], [-3.5, -4.4, 0.95]]; // x, z, radius

const canvas = byId('world');
let renderer;
try {
  renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
} catch {
  document.body.classList.add('no-3d');
  byId('hint').textContent = 'This browser can’t show 3D scenes, so here is a picture of the shop instead.';
}

const scene = new THREE.Scene();
scene.background = new THREE.Color(0xf3dfb4);
const camera = new THREE.PerspectiveCamera(66, 1, 0.05, 60);
camera.rotation.order = 'YXZ';

// ---- Moving around ----

const angleTo = (stop, from) => Math.atan2(from.x - stop.x, from.z - stop.z);

function travelTo(stop) {
  const to = { ...stop.stand, yaw: angleTo(stop, stop.stand) };
  to.yaw = player.yaw + Math.atan2(Math.sin(to.yaw - player.yaw), Math.cos(to.yaw - player.yaw)); // the short way round
  if (reducedMotion) Object.assign(player, to);
  else trip = { from: { ...player }, to, progress: 0 };
}

function updatePlayer(dt) {
  if (trip) {
    trip.progress = Math.min(1, trip.progress + dt / 1.4);
    const eased = trip.progress * trip.progress * (3 - 2 * trip.progress);
    for (const key of ['x', 'z', 'yaw', 'pitch']) player[key] = trip.from[key] + (trip.to[key] - trip.from[key]) * eased;
    if (trip.progress === 1) trip = null;
  } else {
    const held = (...codes) => (codes.some((code) => keys.has(code)) ? 1 : 0);
    player.yaw -= (held('ArrowRight', 'KeyE') - held('ArrowLeft', 'KeyQ')) * 1.8 * dt;
    let right = held('KeyD') - held('KeyA') + stick.x;
    let forward = held('KeyW', 'ArrowUp') - held('KeyS', 'ArrowDown') - stick.y;
    const length = Math.max(1, Math.hypot(right, forward));
    right /= length;
    forward /= length;
    player.x += (right * Math.cos(player.yaw) - forward * Math.sin(player.yaw)) * WALK_SPEED * dt;
    player.z += (-right * Math.sin(player.yaw) - forward * Math.cos(player.yaw)) * WALK_SPEED * dt;
  }

  // Walk around furniture, and stay inside.
  for (const [x, z, radius] of solids) {
    const dx = player.x - x;
    const dz = player.z - z;
    const distance = Math.hypot(dx, dz) || 0.001;
    if (distance < radius) {
      player.x = x + (dx / distance) * radius;
      player.z = z + (dz / distance) * radius;
    }
  }
  const kiln = Math.abs(player.z) < 1.7 ? 2.3 : 0.9;
  player.x = Math.max(-ROOM.x + 0.7, Math.min(ROOM.x - kiln, player.x));
  player.z = Math.max(-ROOM.z + 1, Math.min(ROOM.z - 0.7, player.z));
  camera.position.set(player.x, EYE_HEIGHT, player.z);
  camera.rotation.set(player.pitch, player.yaw, 0);
}

function updateNearby() {
  let closest = null;
  let best = 3.1;
  for (const stop of stops) {
    const dx = stop.x - player.x;
    const dz = stop.z - player.z;
    const distance = Math.hypot(dx, dz);
    const facing = (-Math.sin(player.yaw) * dx - Math.cos(player.yaw) * dz) / distance;
    if (distance < best && facing > 0.55) {
      closest = stop;
      best = distance;
    }
  }
  if (closest === nearby) return;
  nearby = closest;
  showCard(nearby?.id);
}

function showCard(id) {
  for (const { id: stop } of stops) {
    byId(`card-${stop}`).hidden = stop !== id;
    document.querySelector(`[data-stop="${stop}"]`).toggleAttribute('aria-current', stop === id);
  }
  byId('hint').hidden = Boolean(id);
}

function setUpControls(targets) {
  addEventListener('keydown', (event) => {
    if (event.ctrlKey || event.metaKey || event.altKey || event.target.matches('input')) return;
    if (!/^(Arrow|Key[WASDQE]$)/.test(event.code)) return;
    event.preventDefault();
    keys.add(event.code);
    trip = null;
  });
  addEventListener('keyup', (event) => keys.delete(event.code));
  addEventListener('blur', () => keys.clear());

  // Drag to look; a click or tap on a stop walks to it.
  let drag = null;
  canvas.addEventListener('pointerdown', (event) => {
    if (drag) return;
    document.activeElement?.blur();
    drag = { id: event.pointerId, x: event.clientX, y: event.clientY, moved: 0 };
    canvas.setPointerCapture(event.pointerId);
    canvas.classList.add('is-dragging');
  });
  canvas.addEventListener('pointermove', (event) => {
    if (drag?.id !== event.pointerId) return;
    const dx = event.clientX - drag.x;
    const dy = event.clientY - drag.y;
    Object.assign(drag, { x: event.clientX, y: event.clientY, moved: drag.moved + Math.abs(dx) + Math.abs(dy) });
    if (drag.moved < 6) return;
    trip = null;
    player.yaw += dx * 0.004;
    player.pitch = Math.max(-0.9, Math.min(0.7, player.pitch + dy * 0.004));
  });
  const raycaster = new THREE.Raycaster();
  const endDrag = (event) => {
    if (drag?.id !== event.pointerId) return;
    if (event.type === 'pointerup' && drag.moved < 6) {
      raycaster.setFromCamera(new THREE.Vector2((event.clientX / innerWidth) * 2 - 1, 1 - (event.clientY / innerHeight) * 2), camera);
      const hit = stops.map((stop) => ({ stop, at: raycaster.intersectObject(targets[stop.id])[0]?.distance ?? Infinity })).sort((a, b) => a.at - b.at)[0];
      if (hit.at < Infinity) travelTo(hit.stop);
    }
    drag = null;
    canvas.classList.remove('is-dragging');
  };
  canvas.addEventListener('pointerup', endDrag);
  canvas.addEventListener('pointercancel', endDrag);

  const pad = byId('stick');
  const knob = pad.firstElementChild;
  let finger = null;
  const moveStick = (event) => {
    if (event.pointerId !== finger) return;
    const area = pad.getBoundingClientRect();
    const reach = area.width / 2;
    let x = (event.clientX - area.left - reach) / reach;
    let y = (event.clientY - area.top - reach) / reach;
    const length = Math.max(1, Math.hypot(x, y));
    x /= length;
    y /= length;
    Object.assign(stick, { x, y });
    knob.style.transform = `translate(${x * reach * 0.6}px, ${y * reach * 0.6}px)`;
  };
  const releaseStick = (event) => {
    if (event.pointerId !== finger) return;
    finger = null;
    Object.assign(stick, { x: 0, y: 0 });
    knob.style.transform = '';
  };
  pad.addEventListener('pointerdown', (event) => {
    if (finger !== null) return;
    finger = event.pointerId;
    trip = null;
    pad.setPointerCapture(finger);
    moveStick(event);
  });
  pad.addEventListener('pointermove', moveStick);
  pad.addEventListener('pointerup', releaseStick);
  pad.addEventListener('pointercancel', releaseStick);
}

function setUpCards(shop) {
  const list = byId('glazes');
  GLAZES.forEach(({ name }, index) => {
    const label = document.createElement('label');
    const input = Object.assign(document.createElement('input'), { type: 'radio', name: 'glaze', checked: index === 0 });
    input.addEventListener('change', () => shop.setGlaze(index));
    const swatch = document.createElement('span');
    swatch.className = `swatch swatch-${name.toLowerCase()}`;
    label.append(input, swatch, name);
    list.append(label);
  });
  const sliders = ['height', 'belly', 'neck'];
  const shape = () => shop.shapeVase(Object.fromEntries(sliders.map((id) => [id, byId(id).valueAsNumber / 100])));
  sliders.forEach((id) => byId(id).addEventListener('input', shape));
}

// ---- Start ----

function resize() {
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.75));
  renderer.setSize(innerWidth, innerHeight, false);
  camera.aspect = innerWidth / innerHeight;
  camera.fov = camera.aspect < 1 ? 82 : 62;
  camera.updateProjectionMatrix();
}

async function start() {
  await document.fonts.load('800 64px Rubik').catch(() => {}); // the signs are drawn with it
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 0.95;
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFShadowMap;
  const shop = createShop(scene, renderer);
  setUpControls(shop);
  setUpCards(shop);
  for (const stop of stops) document.querySelector(`[data-stop="${stop.id}"]`).addEventListener('click', () => travelTo(stop));
  byId('stops').hidden = false;
  addEventListener('resize', resize);
  resize();
  byId('hint').textContent = touch
    ? 'Use the stick to walk and drag to look around. Tap something to go to it.'
    : 'Walk with W A S D or the arrow keys, and drag to look around. Click something to go to it.';

  let last = performance.now();
  let time = 0;
  let frame = 0;
  renderer.setAnimationLoop((now) => {
    const dt = Math.min(0.05, (now - last) / 1000);
    last = now;
    if (!reducedMotion) time += dt;
    updatePlayer(dt);
    updateNearby();
    shop.update(time);
    // The sun doesn't move and little else does: redraw shadows now and then.
    renderer.shadowMap.autoUpdate = frame % 12 === 0;
    frame += 1;
    renderer.render(scene, camera);
    document.body.classList.add('is-ready');
  });
}

if (renderer) start();
