//DESCRIBE es el nombre de la función que contendrá nuestra prueba
describe('Tipos de localizadores', () => {

    //IT es la descripción de la acción que realizará la prueba
    it('Obtenerlo por medio de un tag', () => {

        //Como en nuestra prueba queremos visitar una página, entonces coloque la URL
        //Recuerde que ya no es necesario la raíz, solo la extensión
        cy.visit('/automation-practice-form')
        cy.get('input') 

    })
    //IT es la descripción de la acción que realizará la prueba
it('Obtenerlo por medio de un atributo', () => {
    //Coloque el atributo dentro de [nombreAtributo="valor(solo si existe)"]
    cy.get('[placeholder="First Name"]')

    //Este tipo de localizaciones servirá para validar las convenciones internacionales de nombramiento y otros
})

//IT es la descripción de la acción que realizará la prueba
it('Obtenerlo por medio de una Etiqueta y un Atributo', () => {
    //Coloque primero el tipo de ETIQUETA y luego el atributo dentro de [nombreAtributo="valor(solo si existe)"]
    cy.get('input[placeholder="Last Name"]')

    //Este tipo de localizaciones servirá para validar las convenciones internacionales de nombramiento y otros
})

//IT es la descripción de la acción que realizará la prueba
it('Obtenerlo por medio de su ID', () => {
    //Coloque de la siguiente forma "#nombreID"
    cy.get('#userEmail')
})

//IT es la descripción de la acción que realizará la prueba
it('Obtenerlo por medio de una clase', () => {
    //Coloque de la siguiente forma ".nombreDeClase"
    cy.get('.col-md-3')
})
//IT es la descripción de la acción que realizará la prueba
it('Obtenerlo por medio de varias clase', () => {
    //Coloque de la siguiente forma ".nombreDeClase"
    cy.get('.col-md-4.col-sm-6')
})
})