// Switch to your project database
use user_management

// Add username field to all existing users (set empty string)
db.users.updateMany(
  {}, 
  { $set: { username: "" } }
);

// Create unique index on username
db.users.createIndex({ "username": 1 }, { unique: true });

// Create users collection with validation
db.createCollection("users", {
   validator: {
      $jsonSchema: {
         bsonType: "object",
         required: ["email", "password"],
         properties: {
            email: { bsonType: "string" },
            password: { bsonType: "string" },
            age: { bsonType: "int", minimum: 1, maximum: 120 },
            gender: { enum: ["Male", "Female", "Other"] },
            phone: { bsonType: "string", pattern: "^[0-9]{10}$" },
            address: { bsonType: "string" },
            comments: { bsonType: "string" },
            created_at: { bsonType: "date" },
            updated_at: { bsonType: "date" }
         }
      }
   }
})

// Create unique index on email
db.users.createIndex({ "email": 1 }, { unique: true })

// Verify collection was created
show collections

// Check database info
db.stats()