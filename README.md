# Running the project
- Requires PHP 8.5 and Composer
- Installing dependacies: `composer install`
- Running the integration script: `php src/integration.php`
- Running tests: `vendor/bin/pest`
- PHP extenstions: `ctype` and `mbstring`

# Design notes

### Validation rules interpretation

#### Required metadata fields
  - Missing required fields are causing validation to fail
  - Fields with empty values(null, '', ' ') are treated as missing and fails validation.
  - Fields with empty values are added in the error message.

### Max size
  - The content count is measured by counting the characters using **mb_strlen**

### Prohibided Words
  - Uses strict comparasion with `in_array` to avoid any wrogfully matching strings like: "007", "7"
  - The rule validates single words only not phrases, hence the name of the **rule** 
  - Matching is case-insensitive
  - The split is made on punctuation but does not cover all symbols such as: "$" and "+"

### Required content
  - Additonal rule created to demonstrate that a new rule is just a class and new rules can be added when need it

## Architectural decisions

### Validation

#### Sctructure

##### Rules

 - Every rule implements the **Validation Rule** interface and it's method **validate** in which the actual validation is made and **Validation Result** is returned
 - Every rule takes the data required for the validation in it's contructor
 - If the validation fails isValid is false and the errorMessages array contains the messages, if isValid is true the errorMessages array is empty

##### Validator

- The Validator class get a **TenantRuleProvider** implementing class to which the list of rules is passed in the contstructor in the `validate` method it runs the `validate` method for each provided rule then it combine the validation information provided in one `ValidationResult` instance and returned it.
- The use **TenenatRuleProvider** provides a level of obstraction, the **Validator** gets the rules and there is no need to know where the rules are coming from which makes it easy to swap it with a database implementation in the future
- The **isValid** value needs to be the only source of truth that's why it's based on the `errorMessages` array: no messages means the document is valid the oposite means it is not
- The code does not stop on error since the Validator's job is to run multiple validation rules and to aggregate their validation results if it stopes on error the user will need to run validation then fix the error from one of the rules then run it again which is time consuming.
- The `isValid` value is derived from the error messages form the rules so it can't contradict each other.
- Invalid rule which does not implement the `ValidationRule` interface fails and `InvalidArgumentException` is thrown

##### Validation Results

- Contains the data picked up from the validation with the following structure:
```
  {
    isValid: bool
    errorMessages: array
  }
```

### Tenants

- **TenantRuleProvider** is containing a sole method `rulesForTenant` and takes the tenant ID
- **ArrayTenantRuleProvider** which takes an array of rules in the constructor, providing the tenant ID to the method it implements returns the set of rules for it
- Unknown tenant means there are no rules defined for it and therefore no rules to validate the document by

### PHP Version

- I've decided to use PHP 8.5 for the project in accordance of the security pacthes provided by the PHP core team for this version, further more it aligns with the brief's requirement for of using PHP 8.1+ that also allow me to use Pest 4.7.8 and it's requirement of PHP 8.3 or higher which brings the readable syntax which will help better understanding the test suite I have not verified the application on PHP 8.1