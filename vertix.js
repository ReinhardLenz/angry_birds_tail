// Angry Birds with Matter.js
// The Coding Train / Daniel Shiffman
// https://thecodingtrain.com/challenges/content/videos/challenges/138-angry-birds-with-matterjs
//https://youtu.be/TDQzoe9nslY

// Code from Challenge: https://editor.p5js.org/codingtrain/sketches/UOR4nIcNS

class Vertix {
  constructor(x1, y1, x2, y2, x3, y3, x4, y4) {
    const options = {
      restitution: 0.5
    };
    
  let x_avg;
  let y_avg;
  
    x_avg=(x1+x2+x3+x4)/4;
    y_avg=(y1+y2+y3+y4)/4;
    this.x1 = x1;
    this.y1 = y1;
    this.x2 = x2;
    this.y2 = y2;
    this.x3 = x3;
    this.y3 = y3;
    this.x4 = x4;
    this.y4 = y4;
  
    this.body = Matter.Bodies.fromVertices(x_avg,y_avg,[[{x:x1, y:y1}, {x:x2, y:y2},{x:x3, y:y3},{x:x4, y:y4},]],{ isStatic: true});
    Matter.World.add(world, this.body);
    this.body.isStatic = true;
  }

  show() {


    push();
    quad(this.x1, this.y1, this.x2, this.y2, this.x3, this.y3, this.x4, this.y4);
    fill(255);
    pop();
  }
}