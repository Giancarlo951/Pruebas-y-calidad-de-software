// DESCRIBE es el nombre de la función que contendrá nuestra prueba
describe('Navegacion', () => {

    // IT es la descripción de la acción que realizará la prueba
    it('Navegar a nuestra primer página', () => {
        // Como en nuestra prueba queremos visitar una página, entonces coloque la URL
        cy.visit('https://ucontinental.edu.pe/')
    })

    // Ahora haremos una prueba para RECARGAR UNA PÁGINA
    it('Recargar página', () => {
        // solo debe colocar el comando de recarga: RELOAD
        cy.reload()
    })

    // Navegar hacia atrás
    it('Navegar hacia atrás', () => {   
        cy.visit('https://www.google.com/')
        cy.visit('https://www.youtube.com/')
        cy.go('back') 
        cy.go('forward')
        
    })

})


