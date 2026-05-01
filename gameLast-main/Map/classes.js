class Sprite{
    constructor({position, velocity, image, frame = {max : 1}, sprites = {}}) {
        this.position = position
        this.image = image
        this.frame = {...frame, val: 0, elapsed : 0}
        this.sprites = sprites
        this.moving = false

    if (this.image.complete) {
        this.width = this.image.width / this.frame.max
        this.height = this.image.height
    } else {
        this.image.onload = () => {
            this.width = this.image.width / this.frame.max
            this.height = this.image.height
        }
    }
    }

    draw(){
        const cropWidth = this.image.width / this.frame.max
        const cropHeight = this.image.height

        c.drawImage(this.image,
                this.frame.val * cropWidth, //crop position x
                0, //crop position y
                cropWidth, //size of crop
                cropHeight, // size of crop
                this.position.x,
                this.position.y,
                this.image.width/this.frame.max,  //frame is 3.3 size of rendered width
                this.image.height //size of rendered height
               )
               if(!this.moving) return

               if (this.frame.max > 1){
                this.frame.elapsed++
               }
               if (this.frame.elapsed % 10 === 0){
                    if (this.frame.val < this.frame.max - 1) this.frame.val++
                    else this.frame.val = 0
                }
    }
}

// Search Bar Logic
const searchContainer = document.getElementById('searchContainer');

// Toggle the search bar expansion
searchBtn.addEventListener('click', () => {
    searchContainer.classList.toggle('active');
    if (searchContainer.classList.contains('active')) {
        searchInput.focus();
    }
});