const value = [1,2,3,4,5,6,7,8,9,10]

// method 1

 const newnum = []
const values = value.forEach( (num) => {
    if (num > 4) {
        newnum.push(num)
    }
    
} )
console.log(newnum);

// method 2

// syntex =  .filter((access each value) => condition)

// const values = value.filter( (num) => num > 4 )
// console.log(values);

// method 3

// const values = value.filter( (num) => {
//     return num > 4
// } )
// console.log(values);

const books = [
    { title: 'Book One', genre: 'Fiction', publish: 1981, edition: 2004 },
    { title: 'Book Two', genre: 'Non-Fiction', publish: 1992, edition: 2008 },
    { title: 'Book Three', genre: 'History', publish: 1999, edition: 2007 },
    { title: 'Book Four', genre: 'Non-Fiction', publish: 1989, edition: 2010 },
    { title: 'Book Five', genre: 'Science', publish: 2009, edition: 2014 },
    { title: 'Book Six', genre: 'Fiction', publish: 1987, edition: 2010 },
    { title: 'Book Seven', genre: 'History', publish: 1986, edition: 1996 },
    { title: 'Book Eight', genre: 'Science', publish: 2011, edition: 2016 },
    { title: 'Book Nine', genre: 'Non-Fiction', publish: 1981, edition: 1989 },
  ];

  // give all the book which is non-fiction genre

  let userbooks = books.filter( (bk) => bk.genre === 'Non-Fiction' )
  console.log(userbooks);
  
// give all the books which is publish after 2000

userbooks = books.filter( (bk) => bk.publish > 2000 )
  console.log(userbooks);

  userbooks = books.filter( (bk) => {
    return bk.publish > 2000} )
  console.log(userbooks);