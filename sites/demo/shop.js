// The made-up pottery shop: room, furniture, pots and light. Everything is
// drawn in code, so there are no model or picture files to download.
import * as THREE from './vendor/three.js';

const { PI, sin, cos } = Math;
export const ROOM = { x: 6, z: 7, height: 4.4 };

export const GLAZES = [
  { name: 'Marigold', color: '#e79a12' },
  { name: 'Lagoon', color: '#0f7c86' },
  { name: 'Brick', color: '#a83c24' },
  { name: 'Moss', color: '#5f7a35' },
  { name: 'Midnight', color: '#22345f' },
];

// The same "random" shop every time.
let seed = 7;
const random = () => {
  seed = (seed * 16807) % 2147483647;
  return seed / 2147483647;
};
const between = (low, high) => low + random() * (high - low);

const matte = (color, roughness = 0.9) => new THREE.MeshStandardMaterial({ color, roughness });

function add(parent, geometry, material, x = 0, y = 0, z = 0) {
  const mesh = new THREE.Mesh(geometry, material);
  mesh.position.set(x, y, z);
  mesh.castShadow = mesh.receiveShadow = true;
  parent.add(mesh);
  return mesh;
}
const box = (parent, material, w, h, d, x, y, z) => add(parent, new THREE.BoxGeometry(w, h, d), material, x, y, z);

function drawTexture(width, height, draw, color = true) {
  const canvas = document.createElement('canvas');
  canvas.width = width;
  canvas.height = height;
  draw(canvas.getContext('2d'), width, height);
  const texture = new THREE.CanvasTexture(canvas);
  if (color) texture.colorSpace = THREE.SRGBColorSpace;
  texture.wrapS = texture.wrapT = THREE.RepeatWrapping;
  texture.anisotropy = 8;
  return texture;
}

// ---- Materials ----

function woodTexture(base, planks, repeatX, repeatY) {
  const texture = drawTexture(1024, 1024, (context, width, height) => {
    const plank = width / planks;
    for (let i = 0; i < planks; i += 1) {
      const color = new THREE.Color(base).offsetHSL(between(-0.012, 0.012), between(-0.05, 0.05), between(-0.045, 0.045));
      context.fillStyle = `#${color.getHexString()}`;
      context.fillRect(i * plank, 0, plank, height);
      for (let line = 0; line < 26; line += 1) {
        const x = i * plank + random() * plank;
        context.strokeStyle = `rgba(50, 25, 8, ${between(0.03, 0.13)})`;
        context.lineWidth = between(0.6, 2.4);
        context.beginPath();
        context.moveTo(x, 0);
        context.bezierCurveTo(x + between(-9, 9), height * 0.3, x + between(-9, 9), height * 0.7, x, height);
        context.stroke();
      }
      context.fillStyle = 'rgba(30, 14, 4, 0.6)';
      context.fillRect(i * plank, 0, 2.5, height);
      context.fillRect(i * plank, random() * height, plank, 2.5);
    }
  });
  texture.repeat.set(repeatX, repeatY);
  return texture;
}

const CLAY = '#c99a72';

// A dipped pot: glossy glaze above a wavy, dripping edge, bare clay below.
function glazeMaterial(color) {
  const width = 1024;
  const height = 512;
  const edge = [];
  let drip = 0;
  for (let x = 0; x <= width; x += 1) {
    const turn = (x / width) * PI * 2;
    if (random() < 0.012) drip = between(14, 58);
    drip *= 0.955;
    edge.push(height * 0.7 + sin(turn * 3) * 13 + sin(turn * 7 + 1) * 8 + drip);
  }
  const paint = (clay, glaze, speckle) => (context) => {
    context.fillStyle = clay;
    context.fillRect(0, 0, width, height);
    context.fillStyle = glaze;
    context.beginPath();
    context.moveTo(0, 0);
    edge.forEach((y, x) => context.lineTo(x, y));
    context.lineTo(width, 0);
    context.fill();
    if (!speckle) return;
    context.lineWidth = 7;
    context.strokeStyle = 'rgba(40, 18, 5, 0.28)'; // glaze is darker where it gathers
    context.beginPath();
    edge.forEach((y, x) => context.lineTo(x, y - 3));
    context.stroke();
    for (let i = 0; i < 1500; i += 1) {
      context.fillStyle = `rgba(45, 22, 8, ${between(0.12, 0.5)})`;
      context.beginPath();
      context.arc(random() * width, random() * height, between(0.4, 1.8), 0, PI * 2);
      context.fill();
    }
  };
  return new THREE.MeshStandardMaterial({
    map: drawTexture(width, height, paint(CLAY, color, true)),
    roughnessMap: drawTexture(width, height, paint('#f0f0f0', '#2c2c2c', false), false),
    roughness: 1,
    envMapIntensity: 1.25,
  });
}

// ---- Pots ----

// Turns a side view, listed as [radius, height] from foot to lip, into a pot.
function lathe(points, segments = 48) {
  const curve = new THREE.SplineCurve(points.map(([r, y]) => new THREE.Vector2(r, y)));
  return new THREE.LatheGeometry(curve.getPoints(40), segments);
}

const POTS = [
  { height: 0.5, points: [[0.1, 0], [0.19, 0.12], [0.2, 0.26], [0.1, 0.38], [0.07, 0.45], [0.1, 0.5]] }, // bottle vase
  { height: 0.4, points: [[0.12, 0], [0.22, 0.1], [0.24, 0.2], [0.18, 0.32], [0.13, 0.36], [0.15, 0.4]] }, // jar
  { height: 0.18, points: [[0.08, 0], [0.16, 0.05], [0.22, 0.12], [0.25, 0.18]] }, // bowl
  { height: 0.24, points: [[0.1, 0], [0.115, 0.02], [0.115, 0.13], [0.118, 0.24]] }, // tumbler
  { height: 0.6, points: [[0.11, 0], [0.13, 0.1], [0.19, 0.32], [0.17, 0.46], [0.09, 0.54], [0.12, 0.6]] }, // tall vase
].map((pot) => ({ ...pot, geometry: lathe(pot.points) }));

function createMug(material, inside) {
  const mug = new THREE.Group();
  add(mug, lathe([[0.2, 0], [0.27, 0.03], [0.3, 0.12], [0.305, 0.4], [0.3, 0.62], [0.305, 0.66]], 96), material);
  add(mug, new THREE.TorusGeometry(0.29, 0.016, 12, 96), inside, 0, 0.66, 0).rotation.x = PI / 2;
  add(mug, new THREE.CylinderGeometry(0.277, 0.27, 0.6, 64, 1, true), inside, 0, 0.36, 0);
  const coffee = add(mug, new THREE.CircleGeometry(0.276, 64), new THREE.MeshStandardMaterial({ color: 0x2a1308, roughness: 0.12 }), 0, 0.56, 0);
  coffee.rotation.x = -PI / 2;
  const handle = new THREE.CatmullRomCurve3([[0.28, 0.54], [0.42, 0.56], [0.52, 0.46], [0.51, 0.28], [0.4, 0.16], [0.28, 0.17]].map(([x, y]) => new THREE.Vector3(x, y, 0)));
  const loop = add(mug, new THREE.TubeGeometry(handle, 48, 0.042, 14), inside);
  loop.scale.z = 1.35;
  return mug;
}

// ---- The room ----

function buildRoom(scene, wood, darkWood) {
  const { x: X, z: Z, height: H } = ROOM;
  const plaster = matte(0xeadbc3);
  const panel = matte(0x0c4a4e, 0.7);

  const floor = add(scene, new THREE.PlaneGeometry(X * 2, Z * 2), new THREE.MeshStandardMaterial({ map: woodTexture('#9a6a3f', 8, 2.4, 2.8), roughness: 0.55 }));
  floor.rotation.x = -PI / 2;
  const ceiling = add(scene, new THREE.PlaneGeometry(X * 2, Z * 2), matte(0xf1e6d2), 0, H, 0);
  ceiling.rotation.x = PI / 2;
  for (let z = -6; z <= 6; z += 2) box(scene, darkWood, X * 2, 0.24, 0.2, 0, H - 0.12, z);

  // Back, front and right walls, with a painted lower half and a rail.
  for (const [w, x, z, turned] of [[X * 2, 0, -Z, false], [X * 2, 0, Z, false], [Z * 2, X, 0, true]]) {
    const wall = new THREE.Group();
    box(wall, plaster, w, H, 0.2, 0, H / 2, 0);
    box(wall, panel, w, 1.1, 0.26, 0, 0.55, 0);
    box(wall, darkWood, w, 0.07, 0.34, 0, 1.12, 0);
    if (turned) wall.rotation.y = PI / 2;
    wall.position.set(x + (turned ? 0.1 : 0), 0, z + (turned ? 0 : Math.sign(z) * 0.1));
    scene.add(wall);
  }

  // The left wall is three tall windows, which let the real sunlight in.
  const left = new THREE.Group();
  left.position.x = -X - 0.1;
  box(left, panel, 0.26, 0.7, Z * 2, 0, 0.35, 0);
  box(left, darkWood, 0.5, 0.08, Z * 2, 0.08, 0.74, 0);
  box(left, plaster, 0.2, H - 3.7, Z * 2, 0, (H + 3.7) / 2, 0);
  for (const [z, width] of [[-6.55, 0.9], [-2.2, 0.8], [2.2, 0.8], [6.55, 0.9]]) box(left, plaster, 0.2, 3, width, 0, 2.22, z);
  for (const z of [-4.35, 0, 4.35]) {
    for (const bar of [-1.75, -0.58, 0.58, 1.75]) box(left, darkWood, 0.09, 2.96, 0.06, 0, 2.24, z + bar);
    for (const y of [0.82, 2.7, 3.68]) box(left, darkWood, 0.09, 0.06, 3.5, 0, y, z);
  }
  scene.add(left);

  // Outside: a late afternoon sky over hills.
  const view = drawTexture(1024, 512, (context, width, height) => {
    const sky = context.createLinearGradient(0, 0, 0, height);
    [[0, '#7fb4c9'], [0.45, '#f3dfb4'], [0.7, '#ffcf87']].forEach(([stop, color]) => sky.addColorStop(stop, color));
    context.fillStyle = sky;
    context.fillRect(0, 0, width, height);
    [['#a9a98a', 0.66, 26], ['#74875f', 0.74, 20], ['#47613f', 0.84, 14]].forEach(([color, level, size], layer) => {
      context.fillStyle = color;
      context.beginPath();
      context.moveTo(0, height);
      for (let x = 0; x <= width; x += 4) context.lineTo(x, height * level + sin(x * 0.008 * (layer + 1) + layer * 2) * size + sin(x * 0.021 + layer) * size * 0.4);
      context.lineTo(width, height);
      context.fill();
    });
  });
  const outside = new THREE.Mesh(new THREE.PlaneGeometry(32, 14), new THREE.MeshBasicMaterial({ map: view, fog: false }));
  outside.position.set(-12.5, 3.7, 0);
  outside.rotation.y = PI / 2;
  scene.add(outside);
}

function addShelves(scene, darkWood, pots) {
  const place = (x, y, z, turn) => {
    const pot = POTS[Math.floor(random() * POTS.length)];
    const mesh = add(scene, pot.geometry, pots[Math.floor(random() * pots.length)], x, y, z);
    mesh.scale.setScalar(between(0.85, 1.1));
    mesh.rotation.y = turn;
  };
  const oak = darkWood;
  for (const y of [1.55, 2.4]) {
    box(scene, oak, 5.2, 0.07, 0.5, 0, y, -ROOM.z + 0.26);
    for (let x = -2.3; x <= 2.35; x += 0.575) place(x + between(-0.05, 0.05), y + 0.035, -ROOM.z + 0.27, random() * 6);
  }
  // By the door, on the right.
  for (const y of [1.55, 2.4]) {
    box(scene, oak, 0.5, 0.07, 3, ROOM.x - 0.26, y, 4.6);
    for (let z = 3.4; z <= 5.9; z += 0.6) place(ROOM.x - 0.27, y + 0.035, z, random() * 6);
  }
  // Pots drying on the window sill, and big ones on the floor.
  for (const z of [-5.4, -4.6, -3.4, -0.9, 0.3, 1.1, 3.6, 5]) place(-ROOM.x + 0.14, 0.78, z, random() * 6);
  for (const [x, z, size, pot] of [[-5.1, -6.2, 2.1, 4], [-4.3, -6.4, 1.6, 1], [5.3, -6.2, 2.2, 0], [-5.3, 6.2, 1.9, 1], [5.2, 2.6, 1.5, 4]]) {
    add(scene, POTS[pot].geometry, pots[Math.floor(random() * pots.length)], x, 0, z).scale.setScalar(size);
  }
}

function addPlant(scene, x, y, z, size) {
  const plant = new THREE.Group();
  const leaf = new THREE.SphereGeometry(1, 10, 8);
  const greens = [matte(0x3f6b35, 0.7), matte(0x567f3c, 0.7), matte(0x2f5a34, 0.7)];
  for (let i = 0; i < 34; i += 1) {
    const turn = i * 2.4;
    const lean = 0.25 + (i / 34) * 1.05;
    const blade = add(plant, leaf, greens[i % 3], sin(turn) * sin(lean) * 0.42, 0.18 + cos(lean) * 0.75, cos(turn) * sin(lean) * 0.42);
    blade.scale.set(0.07, 0.3, 0.018);
    blade.rotation.set(0, turn, 0);
    blade.rotateX(lean);
  }
  plant.position.set(x, y, z);
  plant.scale.setScalar(size);
  scene.add(plant);
}

function addKiln(scene) {
  const kiln = new THREE.Group();
  const bricks = drawTexture(512, 512, (context) => {
    context.fillStyle = '#6d5546';
    context.fillRect(0, 0, 512, 512);
    for (let row = 0; row < 12; row += 1) {
      for (let column = -1; column < 6; column += 1) {
        const color = new THREE.Color('#94533b').offsetHSL(between(-0.012, 0.012), between(-0.08, 0.05), between(-0.06, 0.06));
        context.fillStyle = `#${color.getHexString()}`;
        context.fillRect(column * 90 + (row % 2) * 45 + 3, row * 42.7 + 3, 84, 36.7);
      }
    }
  });
  const brick = new THREE.MeshStandardMaterial({ map: bricks, roughness: 0.95 });
  const dark = matte(0x241a16);
  box(kiln, brick, 2.2, 0.75, 1.7, 0, 0.375, 0);
  box(kiln, brick, 0.55, 1.05, 1.7, -0.825, 1.27, 0);
  box(kiln, brick, 0.55, 1.05, 1.7, 0.825, 1.27, 0);
  box(kiln, brick, 2.2, 0.5, 1.7, 0, 2.05, 0);
  box(kiln, brick, 1, ROOM.height - 2.3, 0.9, 0, (ROOM.height + 2.3) / 2, -0.3);
  box(kiln, dark, 1.1, 1.05, 0.1, 0, 1.27, -0.7);
  const heat = new THREE.MeshBasicMaterial({ color: 0xff7a1c });
  for (let i = 0; i < 5; i += 1) box(kiln, heat, 0.12, 0.05, 1.1, -0.42 + i * 0.21, 0.79, 0).castShadow = false;
  const hot = new THREE.MeshStandardMaterial({ color: 0xd9551b, emissive: 0xff4a0a, emissiveIntensity: 0.9 });
  [[-0.25, 3], [0.03, 1], [0.32, 3]].forEach(([x, pot]) => add(kiln, POTS[pot].geometry, hot, x, 0.8, -0.05));
  const glow = new THREE.PointLight(0xff6a1c, 6, 5, 1.8);
  glow.position.set(0, 1.35, 0.95);
  kiln.add(glow);
  kiln.position.set(ROOM.x - 0.85, 0, 0);
  kiln.rotation.y = -PI / 2;
  scene.add(kiln);
  return (time) => { glow.intensity = 6 + sin(time * 7) * 0.8 + sin(time * 11.3) * 0.6; };
}

function addBoard(scene, darkWood) {
  const board = new THREE.Group();
  const chalk = drawTexture(768, 1024, (context) => {
    context.fillStyle = '#1f2b2a';
    context.fillRect(0, 0, 768, 1024);
    context.textAlign = 'center';
    context.fillStyle = '#ffbf2e';
    context.font = '800 92px Rubik, sans-serif';
    context.fillText('We’re open', 384, 160);
    context.fillStyle = '#f4efe4';
    [['Tue–Fri', '10–6'], ['Saturday', '9–4'], ['Sun–Mon', 'Closed']].forEach(([day, hours], i) => {
      context.font = '400 60px Rubik, sans-serif';
      context.textAlign = 'left';
      context.fillText(day, 90, 320 + i * 100);
      context.textAlign = 'right';
      context.fillText(hours, 678, 320 + i * 100);
    });
    context.textAlign = 'center';
    context.fillStyle = '#9fd0c9';
    context.font = '600 58px Rubik, sans-serif';
    context.fillText('Try the wheel', 384, 730);
    context.fillText('Saturdays at 11', 384, 806);
  });
  const face = add(board, new THREE.PlaneGeometry(1.02, 1.36), new THREE.MeshStandardMaterial({ map: chalk, roughness: 0.85 }), 0, 0.95, 0.031);
  face.castShadow = false;
  box(board, darkWood, 1.18, 1.52, 0.05, 0, 0.95, 0);
  for (const x of [-0.5, 0.5]) box(board, darkWood, 0.07, 1.75, 0.05, x, 0.85, -0.02);
  for (const x of [-0.5, 0.5]) box(board, darkWood, 0.06, 1.75, 0.05, x, 0.82, -0.36).rotation.x = 0.35;
  board.rotation.x = 0;
  board.position.set(-3.5, 0, -4.3);
  board.rotation.y = 0.5;
  scene.add(board);
  return board;
}

function addSign(scene) {
  const texture = drawTexture(1024, 200, (context) => {
    context.clearRect(0, 0, 1024, 200);
    context.textAlign = 'center';
    context.textBaseline = 'middle';
    context.font = '800 130px Rubik, sans-serif';
    context.fillStyle = '#0c4a4e';
    context.fillText('Marigold Clay', 512, 108);
  });
  const sign = new THREE.Mesh(new THREE.PlaneGeometry(4, 0.78), new THREE.MeshStandardMaterial({ map: texture, transparent: true, roughness: 0.8 }));
  sign.position.set(0, 3.42, -ROOM.z + 0.02);
  scene.add(sign);
}

// ---- The wheel ----

const clayMaterial = () => new THREE.MeshStandardMaterial({ color: 0xa97552, roughness: 0.38, side: THREE.DoubleSide });

function vaseGeometry({ height, belly, neck }) {
  const h = 0.3 + height * 0.5;
  const b = 0.12 + belly * 0.2;
  const n = 0.06 + neck * 0.17;
  return lathe([[0.001, 0.01], [0.13, 0], [b * 0.92, h * 0.22], [b, h * 0.42], [(b + n) / 2, h * 0.68], [n, h * 0.86], [n + 0.035, h]], 72);
}

function addWheel(scene, wood, darkWood) {
  const wheel = new THREE.Group();
  const steel = new THREE.MeshStandardMaterial({ color: 0xb9bdbd, roughness: 0.3, metalness: 0.9 });
  add(wheel, new THREE.CylinderGeometry(0.62, 0.55, 0.3, 48), matte(0x0f7c86, 0.4), 0, 0.66, 0);
  add(wheel, new THREE.CylinderGeometry(0.07, 0.07, 0.55, 20), steel, 0, 0.35, 0);
  for (let i = 0; i < 3; i += 1) {
    const turn = (i / 3) * PI * 2 + 0.4;
    box(wheel, darkWood, 0.1, 0.62, 0.1, sin(turn) * 0.42, 0.31, cos(turn) * 0.42);
  }
  const disc = add(wheel, new THREE.CylinderGeometry(0.36, 0.36, 0.05, 64), steel, 0, 0.86, 0);
  const vase = add(wheel, vaseGeometry({ height: 0.6, belly: 0.6, neck: 0.3 }), clayMaterial(), 0, 0.885, 0);
  // Throwing lines, so you can see it turn.
  const mark = drawTexture(512, 256, (context) => {
    context.fillStyle = '#fff';
    context.fillRect(0, 0, 512, 256);
    for (let i = 0; i < 60; i += 1) {
      context.fillStyle = `rgba(90, 50, 25, ${between(0.04, 0.2)})`;
      context.fillRect(random() * 512, random() * 256, between(60, 220), between(1, 3));
    }
  });
  vase.material.map = mark;

  // A stool with a bucket on the side.
  const stool = new THREE.Group();
  add(stool, new THREE.CylinderGeometry(0.27, 0.27, 0.07, 32), wood, 0, 0.6, 0);
  for (let i = 0; i < 3; i += 1) box(stool, darkWood, 0.05, 0.6, 0.05, sin(i * 2.1) * 0.18, 0.3, cos(i * 2.1) * 0.18);
  add(stool, new THREE.CylinderGeometry(0.15, 0.12, 0.22, 24), matte(0xf0e8da, 0.4), 0, 0.745, 0);
  stool.position.set(1.05, 0, -0.45);
  wheel.add(stool);

  wheel.position.set(3.3, 0, -4.2);
  scene.add(wheel);
  return {
    group: wheel,
    shape(values) {
      vase.geometry.dispose();
      vase.geometry = vaseGeometry(values);
    },
    turn(angle) { disc.rotation.y = vase.rotation.y = angle; },
  };
}

// ---- All together ----

export function createShop(scene, renderer) {
  const wood = new THREE.MeshStandardMaterial({ map: woodTexture('#b98452', 4, 1, 1), roughness: 0.6 });
  const darkWood = matte(0x57351d, 0.65);
  const glazes = GLAZES.map(({ color }) => ({ outside: glazeMaterial(color), inside: new THREE.MeshStandardMaterial({ color, roughness: 0.17, side: THREE.DoubleSide }) }));

  buildRoom(scene, wood, darkWood);
  addShelves(scene, darkWood, [...glazes.map((glaze) => glaze.outside), glazeMaterial('#e9e1cf'), glazeMaterial('#7f9d98')]);
  addPlant(scene, -5.3, 0.62, 6.2, 1.5);
  addPlant(scene, -5.1, 1.1, -6.2, 1.5);
  const kiln = addKiln(scene);
  const board = addBoard(scene, darkWood);
  addSign(scene);
  const wheel = addWheel(scene, wood, darkWood);

  // The big mug on its turntable, in the middle of the shop.
  const table = new THREE.Group();
  add(table, new THREE.CylinderGeometry(0.95, 0.95, 0.09, 64), wood, 0, 0.82, 0);
  add(table, new THREE.CylinderGeometry(0.16, 0.24, 0.8, 32), darkWood, 0, 0.4, 0);
  add(table, new THREE.CylinderGeometry(0.55, 0.6, 0.07, 48), darkWood, 0, 0.035, 0);
  add(table, new THREE.CylinderGeometry(0.5, 0.52, 0.06, 64), matte(0xf3ead9, 0.5), 0, 0.895, 0);
  const mug = createMug(glazes[0].outside, glazes[0].inside);
  mug.position.y = 0.925;
  mug.scale.setScalar(1.15);
  table.add(mug);
  table.position.set(0, 0, -1.4);
  scene.add(table);

  // Lamps.
  const bulb = new THREE.MeshBasicMaterial({ color: 0xffe2ae });
  const shade = matte(0x0c4a4e, 0.4);
  const lining = new THREE.MeshBasicMaterial({ color: 0xffdca0, side: THREE.BackSide });
  for (const [x, z, power] of [[0, -1.4, 10], [3.3, -4.2, 9], [-3.5, -3.4, 8]]) {
    add(scene, new THREE.CylinderGeometry(0.012, 0.012, 1, 6), darkWood, x, ROOM.height - 0.5, z).castShadow = false;
    for (const side of [shade, lining]) add(scene, new THREE.CylinderGeometry(0.07, 0.36, 0.28, 40, 1, true), side, x, ROOM.height - 1.05, z).castShadow = false;
    add(scene, new THREE.SphereGeometry(0.09, 16, 12), bulb, x, ROOM.height - 1.12, z).castShadow = false;
    const lamp = new THREE.PointLight(0xffd39a, power, 7, 1.7);
    lamp.position.set(x, ROOM.height - 1.35, z);
    scene.add(lamp);
  }

  // Low sun through the windows.
  scene.add(new THREE.HemisphereLight(0xfff0d8, 0x7a5230, 0.75));
  const sun = new THREE.DirectionalLight(0xffc98a, 4.6);
  sun.position.set(-13, 8.2, 3.4);
  sun.target.position.set(0, 0, -0.6);
  sun.castShadow = true;
  sun.shadow.mapSize.set(2048, 2048);
  Object.assign(sun.shadow.camera, { left: -9, right: 9, top: 8, bottom: -8, near: 1, far: 30 });
  sun.shadow.bias = -0.0004;
  sun.shadow.normalBias = 0.03;
  scene.add(sun, sun.target);

  // Reflections for the glaze: a plain bright room with one window side.
  const mirror = new THREE.Scene();
  mirror.background = new THREE.Color(0x6b5a45);
  const card = (color, strength, w, h, x, y, z) => {
    const mesh = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: new THREE.Color(color).multiplyScalar(strength), side: THREE.DoubleSide }));
    mesh.position.set(x, y, z);
    mesh.lookAt(0, 0, 0);
    mirror.add(mesh);
  };
  for (const z of [-4, 0, 4]) card(0xffe0b0, 7, 2.6, 5, -7, 2, z);
  card(0xffffff, 1.6, 8, 8, 0, 7, 0);
  card(0x7a4a28, 0.6, 16, 16, 0, -6, 0);
  const generator = new THREE.PMREMGenerator(renderer);
  scene.environment = generator.fromScene(mirror, 0.03).texture;
  scene.environmentIntensity = 0.5;
  generator.dispose();

  // Dust in the sunlight.
  const speck = drawTexture(32, 32, (context) => {
    const soft = context.createRadialGradient(16, 16, 0, 16, 16, 16);
    soft.addColorStop(0, '#fff');
    soft.addColorStop(1, 'rgba(255, 255, 255, 0)');
    context.fillStyle = soft;
    context.fillRect(0, 0, 32, 32);
  });
  const spots = new Float32Array(240 * 3).map((_, i) => [between(-5.8, 2), between(0.3, 3.6), between(-6, 6)][i % 3]);
  const dustShape = new THREE.BufferGeometry();
  dustShape.setAttribute('position', new THREE.BufferAttribute(spots, 3));
  const dust = new THREE.Points(dustShape, new THREE.PointsMaterial({ map: speck, color: 0xffe6b8, size: 0.024, transparent: true, opacity: 0.6, depthWrite: false }));
  scene.add(dust);

  return {
    mug: table, wheel: wheel.group, board,
    setGlaze(index) {
      const { outside, inside } = glazes[index];
      mug.children.forEach((part, i) => { if (i !== 3) part.material = i === 0 ? outside : inside; });
    },
    shapeVase: wheel.shape,
    update(time) {
      mug.rotation.y = -0.5 + time * 0.35;
      wheel.turn(time * 5);
      kiln(time);
      dust.position.set(sin(time * 0.1) * 0.3, sin(time * 0.17) * 0.15, cos(time * 0.08) * 0.3);
    },
  };
}
