// array

// const myArr = [0, 1, 2, 3, 4, 5]
// const myHeors = ["shaktiman", "naagraj"]

// const myArr2 = new Array(1, 2, 3, 4)
// console.log(myArr[1]);

// // Array methods

//  myArr.push(6)
//  myArr.push(7)
// myArr.pop()

// myArr.unshift(9)
// myArr.shift()

// console.log(myArr.includes(9));
// console.log(myArr.indexOf(3));

// const newArr = myArr.join()

// console.log(myArr);
// console.log( newArr);


// slice, splice

// console.log("A ", myArr);

// const myn1 = myArr.slice(1, 3)

// console.log(myn1);
// console.log("B ", myArr);


// const myn2 = myArr.splice(1, 3)
// console.log("C ", myArr);
// console.log(myn2);

const m_hero = ["spiderman","ironman","thor"]
const dc_hero = ["batman","superman","flash"]

//m_hero.push(dc_hero)  // Appends new elements to the end of an array, and returns the new length of the array
// console.log(m_hero);

//const allhero = m_hero.concat(dc_hero)   //Combines two or more arrays. This method returns a new array without modifying 
                                         //any existing arrays.
// console.log(allhero)

// const allnewhero = [...m_hero, ...dc_hero]  // [...] spread operator
// console.log(allnewhero)

// const arrayinarray = [1,2,3,4,[3,4],6,[7,8,[9,0]]]
// const realarray = arrayinarray.flat(Infinity)
// console.log(realarray)

//console.log(Array.isArray("Harshit"))
//console.log(Array.from("Harshit"))
//console.log(Array.from({name: "Harshit"}))

let score1 = 100
let score2 = 200
let score3 = 300

console.log(Array.of(score1,score2,score3))  // of = Returns a new array from a set of elements.