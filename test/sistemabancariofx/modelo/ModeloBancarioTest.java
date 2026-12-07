package sistemabancariofx.modelo;

import org.junit.Before;
import org.junit.Test;

import java.math.BigDecimal;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertNull;
import static org.junit.Assert.assertSame;

/**
 * Testes unitários do modelo de domínio bancário com BigDecimal e validações de fronteira.
 */
public class ModeloBancarioTest {

    private Banco banco;
    private ContaCorrente contaCorrente;
    private ContaPoupanca contaPoupanca;

    @Before
    public void setUp() {
        banco = new Banco();
        contaCorrente = new ContaCorrente(
                "001-1", "Ana Silva",
                new BigDecimal("1500.00"), new BigDecimal("500.00"), new BigDecimal("12.50"));
        contaPoupanca = new ContaPoupanca(
                "002-2", "Carlos Lima",
                new BigDecimal("8000.00"), new BigDecimal("0.005"), 10);
        banco.adicionarConta(contaCorrente);
        banco.adicionarConta(contaPoupanca);
    }

    @Test
    public void deveDepositarValorPositivoComPrecisaoExata() {
        BigDecimal novoSaldo = contaCorrente.depositar(new BigDecimal("250.35"));

        assertEquals(new BigDecimal("1750.35"), novoSaldo);
        assertEquals(new BigDecimal("1750.35"), contaCorrente.getSaldo());
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDeveDepositarValorZero() {
        contaCorrente.depositar(BigDecimal.ZERO);
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDeveDepositarValorNegativo() {
        contaCorrente.depositar(new BigDecimal("-50.00"));
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDeveDepositarAbaixoDeUmCentavo() {
        contaCorrente.depositar(new BigDecimal("0.001"));
    }

    @Test
    public void deveSacarDentroDoSaldo() {
        BigDecimal novoSaldo = contaCorrente.sacar(new BigDecimal("500.00"));

        assertEquals(new BigDecimal("1000.00"), novoSaldo);
        assertEquals(new BigDecimal("1000.00"), contaCorrente.getSaldo());
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDeveSacarAcimaDoSaldoMesmoComLimiteDefinido() {
        // Comportamento atual preservado: sacar() valida apenas contra o saldo disponivel.
        contaCorrente.sacar(new BigDecimal("1600.00"));
    }

    @Test
    public void devePreservarSaldoQuandoSaqueFalha() {
        try {
            contaCorrente.sacar(new BigDecimal("1600.00"));
        } catch (OperacaoBancariaException esperado) {
            assertEquals("Saldo insuficiente.", esperado.getMessage());
        }
        assertEquals(new BigDecimal("1500.00"), contaCorrente.getSaldo());
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDeveSacarValorZeroOuNegativo() {
        contaPoupanca.sacar(new BigDecimal("-10.00"));
    }

    @Test
    public void deveAplicarJurosNaContaPoupanca() {
        BigDecimal juros = contaPoupanca.renderJuros();

        assertEquals(new BigDecimal("40.00"), juros);
        assertEquals(new BigDecimal("8040.00"), contaPoupanca.getSaldo());
    }

    @Test
    public void deveRetornarZeroAoRenderJurosComSaldoZerado() {
        ContaPoupanca zerada = new ContaPoupanca(
                "003-3", "Maria Souza",
                BigDecimal.ZERO, new BigDecimal("0.005"), 15);

        BigDecimal juros = zerada.renderJuros();

        assertEquals(new BigDecimal("0.00"), juros);
        assertEquals(new BigDecimal("0.00"), zerada.getSaldo());
    }

    @Test
    public void deveCalcularTributosPorPolimorfismo() {
        assertEquals(new BigDecimal("12.50"), contaCorrente.calcularTributo());
        assertEquals(new BigDecimal("0.15"), contaPoupanca.calcularTributo());
        assertEquals(new BigDecimal("12.65"), banco.totalTributos());
    }

    @Test
    public void deveBuscarContaExistenteERetornarNullParaInexistente() {
        assertSame(contaCorrente, banco.buscar("001-1"));
        assertSame(contaPoupanca, banco.buscar("002-2"));
        assertNull(banco.buscar("999-9"));
        assertNull(banco.buscar("   "));
        assertNull(banco.buscar(null));
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDevePermitirContaComNumeroDuplicado() {
        ContaCorrente duplicada = new ContaCorrente(
                "001-1", "Outro Titular",
                BigDecimal.TEN, BigDecimal.ZERO, BigDecimal.ZERO);
        banco.adicionarConta(duplicada);
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDevePermitirDiaAniversarioInvalido() {
        new ContaPoupanca("004-4", "Joao", BigDecimal.TEN, new BigDecimal("0.005"), 29);
    }

    @Test(expected = OperacaoBancariaException.class)
    public void naoDevePermitirCpfInvalido() {
        new Cliente("Joao", "123.456");
    }

    @Test
    public void deveVincularContasAoClienteSemDuplicar() {
        Cliente cliente = new Cliente("Ana Silva", "123.456.789-00");
        cliente.adicionarConta(contaCorrente);
        cliente.adicionarConta(contaCorrente);
        banco.adicionarCliente(cliente);

        assertEquals(1, cliente.getContas().size());
        assertSame(contaCorrente, cliente.getContas().get(0));
    }

    @Test(expected = UnsupportedOperationException.class)
    public void deveRetornarListaDeContasImutavel() {
        banco.getContas().clear();
    }
}
