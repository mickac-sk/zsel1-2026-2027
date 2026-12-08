/* 1. Zdefiniować klasę Roztwor z dwoma publicznymi polami: masaSubstancji, masaRoztworu (double - oba). Dodać właściwość StezenieProcetowe zwracającą stężenie procentowe. W Main utworzyć roztwór 20g substancji i 180 g rozp. oraz wypisać jego stężenie.
 * 2. Dodać konstruktor, przyjmuje masaSubstancji, masaRoztworu. Zdefiniowa publiczne właściwości tylko do odczytu dla ms i mr (pola mają być prywatne).
 */

class Roztwor
{
    public double masaSubstancji;
    public double masaRoztworu;

    public double Procentowe 
    { 
        get 
        {
            return (masaSubstancji / masaRoztworu) * 100;
        } 
    }
}