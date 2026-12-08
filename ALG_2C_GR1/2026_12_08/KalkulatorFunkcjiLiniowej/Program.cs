/* 1. Zdefiniować klasę FunkcjaLiniowa z dwoma publicznymi polami a i b (typ double) oraz publiczną metodę Wartosc(double x) zwracajaca ax + . W metodzie Main() utworzyć funkcję f(x) = 2x + 1 wypisać f(3).
 */
class FunkcjaLiniowa
{
    public double a;
    public double b;

    public double Wartosc(double x)
    {
        double wynik = a * x + b;
        return wynik;
    }
}
class Program
{
    static void Main()
    {
        FunkcjaLiniowa f1 = new FunkcjaLiniowa();
        f1.a = 2; // f(x) = 2x + 1
        f1.b = 1;
        Console.WriteLine($"f(3) = {f1.Wartosc(3)}");
    }
}