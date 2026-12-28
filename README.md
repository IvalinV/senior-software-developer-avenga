# Design notes

### Validation rules interpretation

#### Required metadata fields
  - Fields with empty values(null, '', ' ') are treated as missing and fails validation.
  - Fields with empty values are added in the error message.

## Architectural decisions

### Validation

#### Sctructure

##### Rules

 - Every rule implements the **Validation Rule** interface and it's method **validate** in which the actual validation is made and **Validation Result** is returned
 - Every rule takes the data required for the validation in it's contructor
 - Each one determines if the rule is passed and sets 2 integral variables: **isValid** and **errorMessages**
 - If the validation fails isValid is false and the errorMessages array contains the messages, if isValid is true the errorMessages array is empty

##### Validator

- The Validator class get a list of rules in it's contstructor in the validate method it runs the validate method for each provided rule then it combine the validation information provided in one Validation Result instance and returned it.

##### Validation Results

- Contains the data picked up from the validation with the following structure:
```
  {
    isValid: bool
    errorMessages: array
  }
```

### Tenants

- TenantRule provider containing a sole method rulesForTenant and takes the tenant ID
- ArrayTenantRuleProvider which takes an array of rules in the constructor, providing the tenant ID to the method it implements returns the set of rules for it

### PHP Version

- I've decided to use PHP 8.5 for the project in accordance of the security pacthes provided by the PHP core team for this version, further more it aligns with the brief's requirement for of using PHP 8.1+ that also allow me to use Pest 4.7.8 and it's requirement of PHP 8.3 or higher which brings the readable syntax which will help better understanding the test suite I have not verified the application on PHP 8.1