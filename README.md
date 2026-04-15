# product api (php)

## how to run
php -S localhost:8000

## endpoints

create product  
POST /products  

get product  
GET /products/{id}  

update product  
PUT /products/{id}  

## sample request

{
  "name": "laptop",
  "price": 50000,
  "quantity": 5
}

## storage
data is stored in products.json file