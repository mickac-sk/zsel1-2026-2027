/* 1. Zdefiniować klasę Roztwor z dwoma publicznymi polami: masaSubstancji, masaRoztworu (double - oba). Dodać właściwość StezenieProcetowe zwracającą stężenie procentowe. W Main utworzyć roztwór 20g substancji i 180 g rozp. oraz wypisać jego stężenie.
 * 2. Dodać konstruktor, przyjmuje masaSubstancji, masaRoztworu. Zdefiniowa publiczne właściwości tylko do odczytu dla ms i mr (pola mają być prywatne).
 */

class Roztwor
{
    private double masaSubstancji;
    private double masaRoztworu;
    private double masaMolowa;
    private double objetoscRozpuszczalnika;
    private double gestosc;
    private double objetoscRoztworu;

    public double MasaSubstancji { get { return masaSubstancji; } }
    public double MasaRoztworu { get { return masaRoztworu; } }
    public double MasaMolowa { get { return masaMolowa; } }
    public double ObjetoscRozpuszczalnika { get
        {
            return objetoscRozpuszczalnika;
        } }

    public double Procentowe 
    { 
        get 
        {
            return (masaSubstancji / masaRoztworu) * 100;
        } 
    }

    public double Molowe
    {
        get
        {
            return (masaSubstancji / masaMolowa) / objetoscRoztworu;
        }
    }

    public Roztwor(double masaSubstancji, double masaRoztworu)
    {
        this.masaSubstancji = masaSubstancji;
        this.masaRoztworu = masaRoztworu;
        gestosc = 1;
        masaMolowa = 0;
        objetoscRozpuszczalnika = masaRoztworu - masaSubstancji;
    }
    public Roztwor(double masaSubstancji, double masaMolowa, double objetoscRoztworu)
    {
        this.masaSubstancji = masaSubstancji;
        this.masaMolowa = masaMolowa;
        this.objetoscRoztworu = objetoscRoztworu;
    }
}

class Program
{
    static void Main()
    {
        Roztwor r1 = new Roztwor(20, 200);
        Console.WriteLine($"Roztwór 20g substancji i 180g rozpuszczalnika = {r1.Procentowe}%");
        Roztwor r2 = new Roztwor(20,124,0.5);
        Console.WriteLine($"Roztwór 20g węglanu wania 1 hydrat w 0.5L roztworu = {r2.Molowe}M");
    }
}