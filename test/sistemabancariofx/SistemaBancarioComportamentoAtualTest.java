package sistemabancariofx;

import org.junit.Before;
import org.junit.Test;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertNull;
import static org.junit.Assert.assertSame;
import static org.junit.Assert.assertTrue;

/**
 * Testes unitários que documentam o comportamento atual das classes de domínio
 * antes da refatoração para pacotes separados, BigDecimal e camada de serviço.
 */
public class SistemaBancarioComportamentoAtualTest {

    private Banco banco;
    private ContaCorrente contaCorrente;
    private ContaPoupanca contaPoupanca;

    @Before
    public void setUp() {
        banco = new Banco();
        contaCorrente = new ContaCorrente("001-1", "Ana Silva", 1500.0, 500.0, 12.50);
        contaPoupanca = new ContaPoupanca("002-2", "Carlos Lima", 8000.0, 0.005, 10);
        banco.adicionarConta(contaCorrente);
        banco.adicionarConta(contaPoupanca);
    }

    @Test
    public void deveDepositarValorPositivo() {
        String msg = contaCorrente.depositar(250.0);

        assertEquals(1750.0, contaCorrente.getSaldo(), 0.001);
        assertTrue(msg.contains("Deposito"));
    }

    @Test
    public void naoDeveDepositarValorZeroOuNegativo() {
        String msgZero = contaCorrente.depositar(0.0);
        String msgNegativo = contaCorrente.depositar(-50.0);

        assertEquals(1500.0, contaCorrente.getSaldo(), 0.001);
        assertEquals("Valor de deposito invalido.", msgZero);
        assertEquals("Valor de deposito invalido.", msgNegativo);
    }

    @Test
    public void deveSacarDentroDoSaldo() {
        String msg = contaCorrente.sacar(500.0);

        assertEquals(1000.0, contaCorrente.getSaldo(), 0.001);
        assertTrue(msg.contains("Saque"));
    }

    @Test
    public void naoDeveSacarAcimaDoSaldoMesmoComLimiteDefinido() {
        // Comportamento atual preservado: ContaCorrente armazena limite,
        // mas sacar() valida apenas contra o saldo disponivel.
        String msg = contaCorrente.sacar(1600.0);

        assertEquals(1500.0, contaCorrente.getSaldo(), 0.001);
        assertEquals("Saldo insuficiente.", msg);
    }

    @Test
    public void naoDeveSacarValorZeroOuNegativo() {
        String msgZero = contaPoupanca.sacar(0.0);
        String msgNegativo = contaPoupanca.sacar(-10.0);

        assertEquals(8000.0, contaPoupanca.getSaldo(), 0.001);
        assertEquals("Valor de saque invalido.", msgZero);
        assertEquals("Valor de saque invalido.", msgNegativo);
    }

    @Test
    public void deveAplicarJurosNaContaPoupanca() {
        String msg = contaPoupanca.renderJuros();

        assertEquals(8040.0, contaPoupanca.getSaldo(), 0.001);
        assertTrue(msg.contains("Juros"));
    }

    @Test
    public void deveCalcularTributosPorPolimorfismo() {
        assertEquals(12.50, contaCorrente.calcularTributo(), 0.0001);
        assertEquals(8000.0 * 0.005 * 0.0038, contaPoupanca.calcularTributo(), 0.0001);
        assertEquals(12.50 + (8000.0 * 0.005 * 0.0038), banco.totalTributos(), 0.0001);
    }

    @Test
    public void deveBuscarContaExistenteERetornarNullParaInexistente() {
        assertSame(contaCorrente, banco.buscar("001-1"));
        assertSame(contaPoupanca, banco.buscar("002-2"));
        assertNull(banco.buscar("999-9"));
    }

    @Test
    public void deveVincularContasAoCliente() {
        Cliente cliente = new Cliente("Ana Silva", "123.456.789-00");
        cliente.adicionarConta(contaCorrente);
        banco.adicionarCliente(cliente);

        assertEquals(1, cliente.getContas().size());
        assertSame(contaCorrente, cliente.getContas().get(0));
    }
}
