
const mongoose = require('mongoose')
const URI = 'mongodb://localhost:27017/AllenHouse25_DB'

mongoose.connect(URI)
  .then(() => {
    console.log("Database Connected Successfully....");
  })
  .catch((err) => {
    console.log("Error Occured " + err);
  })

module.exports = mongoose