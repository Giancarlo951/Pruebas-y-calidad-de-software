// DESCRIBE es el nombre de la función que contendrá nuestra prueba
describe('Primer Prueba', () => {
    // IT es la descripción de la acción que realizará la prueba
    it('Navegar a nuestra primer página', () => {
        // Como en nuestra prueba queremos visitar una página, entonces coloque la URL
        cy.visit('https://www.google.com/')
    })

    it('Navegar a nuestra segunda página', () => {
        // Como en nuestra prueba queremos visitar una página, entonces coloque la URL
        cy.visit('https://www.youtube.com/')
    })

    describe('Primera Prueba Anidada', () => {
        // IT es la descripción de la acción que realizará la prueba
        it('Navegar a nuestra tercera página', () => {
            // Como en nuestra prueba queremos visitar una página, entonces coloque la URL
            cy.visit('https://www.google.com/')
        })

        it('Navegar a nuestra cuarta página', () => {
            // Como en nuestra prueba queremos visitar una página, entonces coloque la URL
            cy.visit('https://ucontinental.edu.pe/')
        })
    })
})

